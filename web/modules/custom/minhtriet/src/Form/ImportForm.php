<?php

namespace Drupal\minhtriet\Form;

use Drupal\Core\Batch\BatchBuilder;
use Drupal\Core\File\FileExists;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\minhtriet\ProductImporter;

/**
 * Trang nhập, xuất sản phẩm.
 */
class ImportForm extends FormBase {

  const MAX_ROWS = 5000;
  const STATUS = ['moi' => 'Thêm mới', 'cap_nhat' => 'Cập nhật', 'giu_nguyen' => 'Không đổi', 'loi' => 'Lỗi'];

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'minhtriet_import';
  }

  /**
   * Nơi giữ kết quả lần nhập gần nhất của người dùng.
   */
  protected static function store() {
    return \Drupal::service('tempstore.private')->get('minhtriet');
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['#attached']['library'][] = 'minhtriet/admin';
    if ($r = self::store()->get('import')) {
      $form['result'] = $this->result($r);
    }
    $form['import'] = ['#type' => 'details', '#title' => 'Nhập sản phẩm từ file CSV', '#open' => TRUE];
    $form['import']['csv'] = ['#type' => 'file', '#title' => 'File CSV', '#description' => 'Lưu từ Excel dưới dạng "CSV UTF-8". Tối đa ' . self::MAX_ROWS . ' sản phẩm một lần.', '#attributes' => ['accept' => '.csv,.txt']];
    $form['import']['zip'] = ['#type' => 'file', '#title' => 'File ZIP chứa ảnh (không bắt buộc)', '#description' => 'Tên file ảnh trong ZIP phải trùng với cột hinh_anh. Dung lượng tối đa máy chủ cho phép: ' . ini_get('upload_max_filesize') . '.', '#attributes' => ['accept' => '.zip']];
    $form['import']['tao_dm'] = ['#type' => 'checkbox', '#title' => 'Tự tạo danh mục chưa có', '#description' => 'Bỏ chọn thì dòng có danh mục lạ sẽ báo lỗi. Danh mục mới chưa hiện trên menu chính, bật trong trang Danh mục.'];
    $form['import']['actions'] = ['#type' => 'actions'];
    $form['import']['actions']['check'] = ['#type' => 'submit', '#value' => 'Kiểm tra trước', '#button_type' => 'primary', '#name' => 'check'];
    $form['import']['actions']['run'] = ['#type' => 'submit', '#value' => 'Nhập ngay', '#name' => 'run'];
    if (\Drupal::moduleHandler()->moduleExists('minhtriet_feeds')) {
      $form['import']['feeds'] = ['#type' => 'link', '#title' => 'Nhập bằng Feeds', '#url' => Url::fromUserInput('/feed/add/nhap_san_pham'), '#prefix' => '<p>', '#suffix' => '</p>'];
    }

    $form['export'] = ['#type' => 'details', '#title' => 'Xuất file', '#open' => TRUE];
    $form['export']['links'] = [
      '#theme' => 'item_list',
      '#items' => [
        ['#type' => 'link', '#title' => 'Xuất tất cả sản phẩm (CSV)', '#url' => Url::fromRoute('minhtriet.export_products')],
        ['#type' => 'link', '#title' => 'Tải file mẫu để nhập (CSV)', '#url' => Url::fromRoute('minhtriet.export_template')],
        ['#markup' => 'Muốn xuất một phần: vào trang Sản phẩm, lọc rồi bấm "Xuất CSV theo bộ lọc".'],
      ],
    ];
    $form['help'] = ['#type' => 'details', '#title' => 'Ý nghĩa từng cột'];
    $rows = [];
    foreach (ProductImporter::COLUMNS as $k => $v) {
      $rows[] = [['data' => $k, 'header' => TRUE], $v];
    }
    $form['help']['table'] = ['#type' => 'table', '#header' => ['Cột', 'Cách ghi'], '#rows' => $rows];
    $form['help']['note'] = ['#markup' => '<p>Có thể bỏ bớt cột. Cột không có trong file thì giữ nguyên dữ liệu cũ. Cột có trong file mà để trống thì dữ liệu cũ bị xoá, trừ mã, tên, ảnh và hien_thi.</p>'];
    return $form;
  }

  /**
   * Bảng kết quả lần chạy gần nhất.
   */
  protected function result(array $r): array {
    $c = $r['count'] + array_fill_keys(array_keys(self::STATUS), 0);
    $out = ['#type' => 'fieldset', '#title' => $r['dry'] ? 'Kết quả kiểm tra (chưa lưu gì)' : 'Kết quả nhập'];
    $out['sum'] = ['#markup' => '<p class="mt-sum">' . implode(' &nbsp; ', array_map(fn($k) => self::STATUS[$k] . ': <strong>' . (int) $c[$k] . '</strong>', array_keys(self::STATUS))) . '</p>'];
    if ($r['log']) {
      $rows = array_map(fn($l) => [$l[0], $l[1], self::STATUS[$l[2]], implode(' ', $l[3])], $r['log']);
      $out['log'] = ['#type' => 'table', '#header' => ['Dòng', 'Sản phẩm', 'Kết quả', 'Ghi chú'], '#rows' => $rows];
      if ($r['more']) {
        $out['more'] = ['#markup' => '<p>Còn ' . (int) $r['more'] . ' dòng có ghi chú chưa hiện.</p>'];
      }
    }
    $out['actions'] = ['#type' => 'actions'];
    if ($r['dry'] && ($c['moi'] || $c['cap_nhat'])) {
      $out['actions']['apply'] = ['#type' => 'submit', '#value' => 'Nhập ' . ($c['moi'] + $c['cap_nhat']) . ' sản phẩm này' . ($c['loi'] ? ', bỏ qua dòng lỗi' : ''), '#button_type' => 'primary', '#name' => 'apply', '#limit_validation_errors' => []];
    }
    $out['actions']['close'] = ['#type' => 'submit', '#value' => 'Đóng kết quả', '#name' => 'close', '#limit_validation_errors' => [], '#submit' => ['::closeResult']];
    return $out;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    $by = $form_state->getTriggeringElement()['#name'] ?? '';
    if ($by === 'close') {
      return;
    }
    $importer = \Drupal::service('minhtriet.importer');
    if ($by === 'apply') {
      $r = self::store()->get('import');
      if (!$r || !is_file($r['csv']) || ($r['zip'] && !is_file($r['zip']))) {
        $form_state->setErrorByName('csv', 'File đã kiểm tra không còn. Hãy chọn lại file.');
        return;
      }
      [$csv, $zip, $make] = [$r['csv'], $r['zip'], !empty($r['make'])];
    }
    else {
      $up = fn($name, $ext) => file_save_upload($name, ['FileExtension' => ['extensions' => $ext]], 'temporary://', 0, FileExists::Rename);
      $file = $up('csv', 'csv txt');
      if (!$file) {
        $form_state->setErrorByName('csv', 'Hãy chọn file CSV.');
        return;
      }
      $csv = $file->getFileUri();
      $make = (bool) $form_state->getValue('tao_dm');
      $z = $up('zip', 'zip');
      if ($z === FALSE) {
        $form_state->setErrorByName('zip', 'Không nhận được file ZIP.');
        return;
      }
      $zip = $z ? $z->getFileUri() : NULL;
    }
    try {
      $rows = $importer->read($csv);
      $names = $zip ? $importer->zipNames($zip) : [];
    }
    catch (\InvalidArgumentException $e) {
      $form_state->setErrorByName('csv', $e->getMessage());
      return;
    }
    if (count($rows) > self::MAX_ROWS) {
      $form_state->setErrorByName('csv', 'File có ' . count($rows) . ' sản phẩm, tối đa ' . self::MAX_ROWS . ' một lần. Hãy chia nhỏ file.');
      return;
    }
    $seen = [];
    foreach ($rows as $line => $row) {
      $code = mb_strtoupper(ProductImporter::text($row['ma_san_pham'] ?? ''));
      if ($code !== '' && isset($seen[$code])) {
        $form_state->setErrorByName('csv', "Mã $code bị trùng ở dòng {$seen[$code]} và dòng $line.");
        return;
      }
      $seen[$code] = $line;
    }
    $form_state->set('job', ['csv' => $csv, 'zip' => $zip, 'names' => $names, 'lines' => array_keys($rows), 'make' => $make, 'links' => (bool) array_filter($rows, fn($x) => str_contains($x['hinh_anh'] ?? '', '://'))]);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $job = $form_state->get('job');
    $dry = ($form_state->getTriggeringElement()['#name'] ?? '') === 'check';
    if ($job['zip'] && !$dry) {
      \Drupal::service('minhtriet.importer')->unzip($job['zip']);
    }
    $batch = (new BatchBuilder())->setTitle($dry ? 'Đang kiểm tra' : 'Đang nhập sản phẩm')->setFinishCallback([static::class, 'finish']);
    foreach (array_chunk($job['lines'], !$dry && $job['links'] ? 4 : 25) as $lines) {
      $batch->addOperation([static::class, 'step'], [$job['csv'], $lines, $dry, $job['names'], $job['zip'], $job['make']]);
    }
    batch_set($batch->toArray());
  }

  /**
   * Bỏ bảng kết quả.
   */
  public function closeResult(array &$form, FormStateInterface $form_state) {
    self::store()->delete('import');
  }

  /**
   * Nhập một nhóm dòng.
   */
  public static function step(string $csv, array $lines, bool $dry, array $names, ?string $zip, bool $make, &$context) {
    $res = &$context['results'];
    $res += ['dry' => $dry, 'csv' => $csv, 'zip' => $zip, 'make' => $make, 'count' => [], 'log' => [], 'more' => 0];
    $importer = \Drupal::service('minhtriet.importer');
    $importer->createCategories = $make;
    $rows = $importer->read($csv);
    foreach ($lines as $line) {
      try {
        $r = $importer->saveRow($rows[$line], $dry, $names);
      }
      catch (\Throwable $e) {
        \Drupal::logger('minhtriet')->error('Nhập dòng @l: @m', ['@l' => $line, '@m' => $e->getMessage()]);
        $r = ['status' => 'loi', 'name' => $rows[$line]['ten'] ?? '', 'messages' => ['Lỗi hệ thống, xem Nhật ký website.']];
      }
      $res['count'][$r['status']] = ($res['count'][$r['status']] ?? 0) + 1;
      if ($r['messages']) {
        if (count($res['log']) < 200) {
          $res['log'][] = [$line, $r['name'], $r['status'], $r['messages']];
        }
        else {
          $res['more']++;
        }
      }
    }
  }

  /**
   * Kết thúc.
   */
  public static function finish($success, array $results, array $operations) {
    if ($results) {
      self::store()->set('import', $results);
    }
    if (!$success) {
      \Drupal::messenger()->addError('Quá trình nhập bị dừng giữa chừng. Kết quả bên dưới là phần đã chạy.');
    }
  }

}

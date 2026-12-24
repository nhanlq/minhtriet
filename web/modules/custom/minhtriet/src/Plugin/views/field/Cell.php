<?php

namespace Drupal\minhtriet\Plugin\views\field;

use Drupal\Core\Url;
use Drupal\minhtriet\Catalog;
use Drupal\views\Attribute\ViewsField;
use Drupal\views\Plugin\views\field\FieldPluginBase;
use Drupal\views\ResultRow;

/**
 * Hiện một cột của đơn hàng hoặc lời nhắn. Kiểu lấy từ khoá "cell" trong views data.
 */
#[ViewsField('minhtriet_cell')]
class Cell extends FieldPluginBase {

  /**
   * {@inheritdoc}
   */
  public function render(ResultRow $values) {
    $v = $this->getValue($values);
    switch ($this->definition['cell'] ?? '') {
      case 'order':
        return ['#type' => 'link', '#title' => $v, '#url' => Url::fromRoute('minhtriet.admin_order', ['oid' => $values->oid])];

      case 'date':
        return ['#plain_text' => Catalog::date((int) $v)];

      case 'money':
        return ['#plain_text' => Catalog::vnd((int) $v)];

      case 'items':
        $lines = array_map(fn($i) => trim(($i['ma'] ?? '') . ' ' . $i['name']) . ' x ' . $i['q'], json_decode((string) $v, TRUE) ?: []);
        return ['#type' => 'inline_template', '#template' => '{% for l in lines|slice(0, 4) %}<div>{{ l }}</div>{% endfor %}{% if lines|length > 4 %}<div>và {{ lines|length - 4 }} món nữa</div>{% endif %}', '#context' => ['lines' => $lines]];

      case 'status':
        return ['#type' => 'inline_template', '#template' => '<span class="mt-status mt-status--{{ k }}">{{ t }}</span>', '#context' => ['k' => $v, 't' => Catalog::STATUS[$v] ?? $v]];

      case 'receive':
        return ['#plain_text' => $v === 'ship' ? 'Giao tận nơi' : 'Nhận tại cửa hàng'];

      case 'handled':
        return ['#type' => 'inline_template', '#template' => '<span class="mt-status mt-status--{{ v ? "xong" : "moi" }}">{{ v ? "Đã trả lời" : "Chưa trả lời" }}</span>', '#context' => ['v' => (int) $v]];
    }
    return ['#type' => 'inline_template', '#template' => '{{ v|nl2br }}', '#context' => ['v' => (string) $v]];
  }

}

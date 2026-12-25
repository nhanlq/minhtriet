/* Chức năng cửa hàng Minh Triết. Dữ liệu lấy từ Drupal qua drupalSettings và /minhtriet/san-pham.json */
(async (drupalSettings) => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const CFG = drupalSettings.minhtriet;
  if (!CFG) return;
  const SHOP = CFG.shop, CATEGORIES = CFG.categories, URLS = CFG.urls;
  const root = $('[data-mt-page]');
  let PRODUCTS = null;
  const MAX_QTY = 9999;
  const params = new URLSearchParams(location.search);
  const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const vnd = (v) => v == null ? 'Liên hệ' : String(v).replace(/\B(?=(\d{3})+$)/g, '.') + 'đ';
  const plain = (s) => String(s).toLowerCase().replace(/đ/g, 'd').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  const find = (id) => PRODUCTS.find((p) => p.id === id);
  const catOf = (slug) => CATEGORIES.find((c) => c.slug === slug);
  const offOf = (p) => p.old > p.price && p.price ? (p.off || Math.round((1 - p.price / p.old) * 100)) : 0;
  const pic = (p) => esc(p.images[0] || '');
  const zaloUrl = () => SHOP.zalo_url;
  const askSi = (p, name = p.name) => `Chào ${SHOP.name}, tôi muốn hỏi giá sỉ: ${p.ma ? p.ma + ' ' : ''}${name}`;

  /* ---------- Google Analytics, Tag Manager: chỉ gửi khi đã nhập mã, không gửi tên, điện thoại, địa chỉ ---------- */
  const track = (name, data) => { try { 
      if (window.mtGa || window.mtGtm) window.gtag('event', name, data);
      // Bản sao theo mẫu dataLayer, dùng cho thẻ khác đặt trong Tag Manager.
      if (window.mtGtm) { window.dataLayer.push({ ecommerce: null }); window.dataLayer.push(data.items ? { event: name, ecommerce: data } : { event: name, ...data }); }
    } catch (e) { /* bị chặn thì bỏ qua */ } };
  const gaItem = (p, price, q = 1, size = '') => ({ item_id: p.ma || p.id, item_name: p.name, item_brand: p.brand, item_category: p.catName, ...(size ? { item_variant: size } : {}), ...(price != null ? { price } : {}), quantity: q });

  /* ---------- Lưu trữ trong trình duyệt ---------- */
  const mem = {};
  const store = {
    get(k, d) { try { const v = localStorage.getItem('mt_' + k); return v ? JSON.parse(v) : d; } catch (e) { return k in mem ? mem[k] : d; } },
    set(k, v) { mem[k] = v; try { localStorage.setItem('mt_' + k, JSON.stringify(v)); } catch (e) { /* trình duyệt chặn lưu */ } }
  };
  const getCart = () => store.get('cart', []).filter((l) => { const p = find(l.id); return p && p.price != null; });
  const setCart = (c) => { store.set('cart', c); badges(); };
  const getWish = () => store.get('wish', []).filter(find);
  const setWish = (w) => { store.set('wish', w); badges(); };
  const variant = (p, size) => p.sizes.find((z) => z.name === size) || p.sizes[0] || { name: '', price: p.price, old: p.old, tiers: p.tiers };
  // Đơn giá theo số lượng: mức giá sỉ cao nhất mà khách đã đạt, và mức kế tiếp
  const unitOf = (v, q) => v.tiers.reduce((u, t) => q >= t.qty ? Math.min(u, t.price) : u, v.price);
  const nextTier = (v, q) => v.price == null ? null : v.tiers.find((t) => t.qty > q);
  const hint = (v, q) => { const t = nextTier(v, q); return t ? `Mua thêm ${num(t.qty - q)} để được giá ${vnd(t.price)} mỗi sản phẩm.` : ''; };
  const num = (n) => String(n).replace(/\B(?=(\d{3})+$)/g, '.');
  const addCart = (id, size = '', q = 1) => {
    const p = find(id), vr = variant(p, size), s = vr.name, c = getCart();
    track('add_to_cart', { currency: 'VND', value: unitOf(vr, q) * q, items: [gaItem(p, unitOf(vr, q), q, s)] });
    const l = c.find((x) => x.id === id && x.size === s);
    if (l) l.q = Math.min(MAX_QTY, l.q + q); else c.push({ id, size: s, q });
    setCart(c);
  };
  const cartLines = () => getCart().map((l) => { const p = find(l.id), v = variant(p, l.size), unit = unitOf(v, l.q); return { ...l, p, v, unit, sum: unit * l.q, label: lineName(p, v.name) }; });
  const lineName = (p, size) => !size || !p.sizes.length ? p.name : p.name.includes(p.sizes[0].name) ? p.name.replaceAll(p.sizes[0].name, size) : p.name + ' (' + size + ')';
  const total = (ls) => ls.reduce((a, l) => a + l.sum, 0);

  function badges() {
    const n = getCart().reduce((a, l) => a + l.q, 0), w = getWish().length;
    $$('[data-cart-count]').forEach((e) => { e.textContent = n; });
    $$('[data-wish-count]').forEach((e) => { e.textContent = w; });
    $$('[data-wish]').forEach((b) => {
      const on = getWish().includes(b.dataset.wish);
      b.setAttribute('aria-pressed', on);
      b.setAttribute('aria-label', on ? 'Bỏ yêu thích' : 'Thêm vào yêu thích');
      const i = $('i', b); if (i) i.className = on ? 'bi bi-heart-fill text-danger' : 'bi bi-heart';
    });
  }

  function toast(msg, link) {
    const box = $('#toasts'), el = document.createElement('div');
    el.className = 'toast align-items-center text-bg-dark border-0'; el.setAttribute('role', 'status');
    el.innerHTML = `<div class="d-flex"><div class="toast-body fs-6">${esc(msg)}${link ? ` <a class="text-warning fw-bold ms-1" href="${link[1]}">${esc(link[0])}</a>` : ''}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Đóng"></button></div>`;
    box.append(el); el.addEventListener('hidden.bs.toast', () => el.remove());
    new bootstrap.Toast(el, { delay: 3500 }).show();
  }

  async function copy(text) {
    try { await navigator.clipboard.writeText(text); return true; } catch (e) {
      const t = document.createElement('textarea'); t.value = text; t.style.cssText = 'position:fixed;opacity:0'; document.body.append(t); t.select();
      let ok = false; try { ok = document.execCommand('copy'); } catch (x) { ok = false; } t.remove(); return ok;
    }
  }

  /* ---------- Thẻ sản phẩm ---------- */
  const card = (p) => `
    <article class="card product h-100">
      ${offOf(p) ? `<span class="sale">-${offOf(p)}%</span>` : ''}
      <button type="button" class="btn heart" data-wish="${p.id}"><i class="bi bi-heart"></i></button>
      <a href="${esc(p.url)}" tabindex="-1" aria-hidden="true"><img src="${pic(p)}" alt="${esc(p.name)}" loading="lazy"></a>
      <div class="card-body d-flex flex-column">
        <h3 class="name"><a class="stretched" href="${esc(p.url)}">${esc(p.name)}</a></h3>
        <div class="d-flex justify-content-between align-items-end mt-auto gap-1">
          <div><span class="price">${vnd(p.price)}</span>${offOf(p) ? ` <s class="old">${vnd(p.old)}</s>` : ''}</div>
          ${p.price != null ? `<button type="button" class="btn btn-primary cart" data-add="${p.id}" aria-label="Thêm ${esc(p.name)} vào giỏ"><i class="bi bi-cart3"></i></button>`
            : `<a class="btn btn-zalo cart" href="${zaloUrl()}" target="_blank" rel="noopener" data-zalo="Tôi muốn hỏi giá: ${esc(p.name)}" aria-label="Hỏi giá qua Zalo"><i class="bi bi-chat-dots"></i></a>`}
        </div>
        <div class="si"><span>Giá sỉ: <strong>Liên hệ</strong></span><a class="zl" href="${zaloUrl()}" target="_blank" rel="noopener" data-zalo="${esc(askSi(p))}" aria-label="Hỏi giá sỉ ${esc(p.name)} qua Zalo">Zalo</a></div>
      </div>
    </article>`;
  const grid = (list) => list.map((p) => `<div class="col">${card(p)}</div>`).join('');

  /* ---------- Dùng chung mọi trang ---------- */
  document.addEventListener('click', (e) => {
    const add = e.target.closest('[data-add]');
    if (add) { addCart(add.dataset.add); toast('Đã thêm vào giỏ hàng.', ['Xem giỏ', URLS.checkout]); }
    const w = e.target.closest('[data-wish]');
    if (w) {
      const id = w.dataset.wish, list = getWish(), on = list.includes(id);
      if (!on) { const wp = find(id); track('add_to_wishlist', { currency: 'VND', value: wp.price || 0, items: [gaItem(wp, wp.price)] }); }
      setWish(on ? list.filter((x) => x !== id) : [...list, id]);
      toast(on ? 'Đã bỏ khỏi yêu thích.' : 'Đã lưu vào yêu thích.', on ? null : ['Xem', URLS.wishlist]);
      document.dispatchEvent(new Event('wish'));
    }
    const link = e.target.closest('a[href*="zalo.me/"], a[href^="tel:"]');
    if (link) track(link.href.startsWith('tel:') ? 'bam_goi_dien' : 'bam_zalo', { trang: location.pathname });
    const z = e.target.closest('[data-zalo]');
    if (z && z.dataset.zalo) copy(z.dataset.zalo).then((ok) => toast(ok ? 'Đã chép nội dung. Dán vào khung chat Zalo để gửi.' : 'Đang mở Zalo.'));
  });

  function initShared() {
    $$('[data-qr]').forEach((e) => { const q = qrcode(0, 'M'); q.addData(e.dataset.qr); q.make(); e.innerHTML = q.createSvgTag({ cellSize: 4, margin: 8, scalable: true }); });
    const input = $('#q'), box = $('#goi-y');
    // Khách gõ trước khi dữ liệu tải xong thì giữ nguyên chữ và gợi ý ngay.
    const typed = document.activeElement === input && input.value;
    if (!typed) input.value = params.get('q') || '';
    const close = () => { box.classList.remove('show'); box.innerHTML = ''; };
    input.addEventListener('input', () => {
      const r = input.value.trim() ? search(input.value).slice(0, 6) : [];
      if (!r.length) return close();
      box.innerHTML = r.map((p) => `<a class="dropdown-item d-flex align-items-center gap-3" href="${esc(p.url)}"><img src="${pic(p)}" alt="" width="44" height="40"><span class="text-wrap flex-grow-1">${esc(p.name)}</span><strong class="text-danger">${vnd(p.price)}</strong></a>`).join('');
      box.classList.add('show');
    });
    if (typed && typed !== params.get('q')) input.dispatchEvent(new Event('input'));
    document.addEventListener('click', (e) => { if (!e.target.closest('.search')) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
    badges();
  }
  const search = (q) => { const w = plain(q).split(/\s+/).filter(Boolean); return PRODUCTS.filter((p) => { const t = plain([p.ma, p.name, ...p.type, ...(p.sub || []), p.brand, p.catName].join(' ')); return w.every((x) => t.includes(x)); }); };

  const pages = {
    /* ---------- Giới thiệu / khuyến mãi ---------- */
    about() {
      const open = () => { const t = $(`[data-bs-target="${location.hash}"]`); if (t && t.dataset.bsToggle === 'pill') { bootstrap.Tab.getOrCreateInstance(t).show(); $('#chinh-sach').scrollIntoView(); } };
      window.addEventListener('hashchange', open); open();
    },

    /* ---------- Danh mục ---------- */
    category() {
      const PER = 12;
      const PRICES = [['all', 'Tất cả mức giá', 0, Infinity], ['1', 'Dưới 20.000đ', 0, 19999], ['2', '20.000đ - 50.000đ', 20000, 50000], ['3', '50.000đ - 100.000đ', 50001, 100000], ['4', '100.000đ - 500.000đ', 100001, 500000], ['5', 'Trên 500.000đ', 500001, Infinity]];
      const cat = catOf(params.get('cat')), q = (params.get('q') || '').trim();
      let base = q ? search(q) : PRODUCTS; if (cat) base = base.filter((p) => p.cat === cat.slug);
      const con = params.get('con'), inCon = con ? base.filter((p) => (p.sub || []).includes(con)) : []; if (inCon.length) base = inCon;
      const keys = cat ? ['type', 'brand', 'origin'] : ['cat', 'brand', 'origin'];
      const names = { cat: 'Danh mục', type: 'Loại sản phẩm', brand: 'Thương hiệu', origin: 'Xuất xứ' };
      const label = (k, v) => k === 'cat' ? catOf(v).name : v;
      const st = { price: PRICES.some((r) => r[0] === params.get('price')) ? params.get('price') : 'all', sale: params.get('sale') === '1', sort: params.get('sort') || 'hot', page: Math.max(1, parseInt(params.get('page'), 10) || 1) };
      const vals = {}; keys.forEach((k) => { vals[k] = [...new Set(base.flatMap((p) => p[k]))].filter(Boolean); st[k] = k === 'cat' ? params.getAll('nhom') .filter((v) => vals[k].includes(v)) : params.getAll(k).filter((v) => vals[k].includes(v)); });

      const title = q ? `Kết quả cho “${q}”` : con ? con : cat ? cat.name : st.sale ? 'Khuyến mãi' : 'Tất cả sản phẩm';
      $('#ten-dm').textContent = title; $('#crumb').textContent = title;
      $('#mo-ta-dm').textContent = q ? 'Tìm trong tên, loại và thương hiệu sản phẩm.' : cat ? cat.desc : st.sale ? 'Sản phẩm đang giảm giá tại cửa hàng.' : 'Sách, văn phòng phẩm và thiết bị cho học tập, công việc.';
      const inPrice = (p, k) => { const r = PRICES.find((x) => x[0] === k); return k === 'all' || (p.price != null && p.price >= r[2] && p.price <= r[3]); };
      const opt = (type, k, v, text, n) => `<div class="form-check"><input class="form-check-input" type="${type}" name="${k}" value="${esc(v)}" id="f-${k}-${plain(v).replace(/\W+/g, '-')}"><label class="form-check-label d-flex justify-content-between" for="f-${k}-${plain(v).replace(/\W+/g, '-')}"><span>${esc(text)}</span><span class="text-secondary">${n}</span></label></div>`;
      const SHOW = 10;
      const group = (k) => {
        const n = new Map(); base.forEach((p) => [].concat(p[k]).forEach((v) => n.set(v, (n.get(v) || 0) + 1)));
        const list = [...vals[k]].sort((a, b) => st[k].includes(b) - st[k].includes(a) || n.get(b) - n.get(a)).map((v) => opt('checkbox', k, v, label(k, v), n.get(v)));
        if (!list.length) return '';
        const rest = list.slice(SHOW);
        return `<fieldset><legend>${names[k]}</legend>${list.slice(0, SHOW).join('')}${rest.length ? `<details class="them"><summary>Xem thêm ${rest.length} mục</summary>${rest.join('')}</details>` : ''}</fieldset>`;
      };
      const form = $('#bo-loc');
      form.innerHTML = group(keys[0]) + `<fieldset><legend>Khoảng giá</legend>${PRICES.map((r) => opt('radio', 'price', r[0], r[1], base.filter((p) => inPrice(p, r[0])).length)).join('')}</fieldset>` + keys.slice(1).map(group).join('') +
        '<div class="form-check pt-3 border-top"><input class="form-check-input" type="checkbox" name="sale" id="f-sale"><label class="form-check-label fw-bold" for="f-sale">Chỉ hàng đang giảm giá</label></div>';

      const draw = () => {
        $$('input', form).forEach((i) => { i.checked = i.name === 'sale' ? st.sale : i.name === 'price' ? st.price === i.value : st[i.name].includes(i.value); });
        $('#sap-xep').value = st.sort;
        let r = base.filter((p) => keys.every((k) => !st[k].length || [].concat(p[k]).some((v) => st[k].includes(v))) && inPrice(p, st.price) && (!st.sale || offOf(p)));
        const num = (p, d) => p.price == null ? d : p.price;
        const by = { hot: (a, b) => b.reviews - a.reviews, asc: (a, b) => num(a, Infinity) - num(b, Infinity) || 0, desc: (a, b) => num(b, -1) - num(a, -1), off: (a, b) => offOf(b) - offOf(a) };
        r.sort(by[st.sort] || by.hot);
        const pagesN = Math.max(1, Math.ceil(r.length / PER)); st.page = Math.min(st.page, pagesN);
        $('#tong').textContent = r.length;
        $('#ds').innerHTML = grid(r.slice((st.page - 1) * PER, st.page * PER));
        $('#trong').hidden = r.length > 0;
        const chips = []; keys.forEach((k) => st[k].forEach((v) => chips.push([k, v, label(k, v)])));
        if (st.price !== 'all') chips.push(['price', '', PRICES.find((x) => x[0] === st.price)[1]]);
        if (st.sale) chips.push(['sale', '', 'Đang giảm giá']);
        $('#chips').innerHTML = chips.map((c) => `<button type="button" class="btn btn-sm chip" data-k="${c[0]}" data-v="${esc(c[1])}">${esc(c[2])} <i class="bi bi-x-lg" aria-label="Bỏ lọc"></i></button>`).join('');
        const u = new URLSearchParams(); if (cat) u.set('cat', cat.slug); if (q) u.set('q', q); if (con) u.set('con', con);
        keys.forEach((k) => st[k].forEach((v) => u.append(k === 'cat' ? 'nhom' : k, v)));
        if (st.price !== 'all') u.set('price', st.price); if (st.sale) u.set('sale', '1'); if (st.sort !== 'hot') u.set('sort', st.sort);
        const pageUrl = (n) => { const x = new URLSearchParams(u); if (n > 1) x.set('page', n); return location.pathname + (x.toString() ? '?' + x : ''); };
        $('#phan-trang').innerHTML = pagesN < 2 ? '' : Array.from({ length: pagesN }, (_, i) => i + 1).filter((i) => i === 1 || i === pagesN || Math.abs(i - st.page) <= (st.page === 1 || st.page === pagesN ? 2 : 1))
          .map((i, x, a) => `${x && i - a[x - 1] > 1 ? '<li class="page-item disabled"><span class="page-link">…</span></li>' : ''}<li class="page-item ${i === st.page ? 'active' : ''}"><a class="page-link" href="${esc(pageUrl(i))}" data-page="${i}" aria-label="Trang ${i}"${i === st.page ? ' aria-current="page"' : ''}>${i}</a></li>`).join('');
        try { history.replaceState(null, '', pageUrl(st.page)); } catch (e) { /* mở bằng file:// */ }
        badges();
      };
      const drop = (k, v) => { if (k === 'price') st.price = 'all'; else if (k === 'sale') st.sale = false; else st[k] = st[k].filter((x) => x !== v); st.page = 1; draw(); };
      form.addEventListener('change', (e) => {
        const i = e.target; st.page = 1;
        if (i.name === 'sale') st.sale = i.checked; else if (i.name === 'price') st.price = i.value; else st[i.name] = i.checked ? [...st[i.name], i.value] : st[i.name].filter((x) => x !== i.value);
        draw();
      });
      $('#chips').addEventListener('click', (e) => { const b = e.target.closest('[data-k]'); if (b) drop(b.dataset.k, b.dataset.v); });
      $$('[data-clear]').forEach((b) => b.addEventListener('click', () => { keys.forEach((k) => { st[k] = []; }); st.price = 'all'; st.sale = false; st.page = 1; draw(); }));
      $('#sap-xep').addEventListener('change', (e) => { st.sort = e.target.value; st.page = 1; draw(); });
      $('#phan-trang').addEventListener('click', (e) => { const b = e.target.closest('[data-page]'); if (b && !e.ctrlKey && !e.metaKey && !e.shiftKey) { e.preventDefault(); st.page = +b.dataset.page; draw(); $('#ket-qua').scrollIntoView(); } });
      draw();
    },

    /* ---------- Chi tiết sản phẩm ---------- */
    product() {
      const p = find(root.dataset.id); if (!p) return;
      let size = variant(p, params.get('size')).name;
      track('view_item', { currency: 'VND', value: p.price || 0, items: [gaItem(p, p.price)] });
      $('#anh').addEventListener('slide.bs.carousel', (e) => { $$('#thumbs .thumb').forEach((t, i) => t.classList.toggle('active', i === e.to)); const n = $('#dem-anh'); if (n) n.textContent = (e.to + 1) + ' / ' + Math.max(1, $$('#thumbs .thumb').length); });
      $('#yeu-thich').dataset.wish = p.id;
      const qty = $('#so-luong'), n = () => Math.min(MAX_QTY, Math.max(1, parseInt(qty.value, 10) || 1));
      const draw = () => {
        const v = variant(p, size), off = offOf({ ...p, ...v, off: !p.sizes.length || v.name === p.sizes[0].name ? p.off : 0 });
        $('#ten-sp').textContent = p.sizes.length && p.name.includes(p.sizes[0].name) ? lineName(p, size) : p.name;
        const unit = v.price == null ? null : unitOf(v, n()), si = unit != null && unit < v.price;
        const was = off ? v.old : si ? v.price : 0, cut = si ? Math.round((1 - unit / was) * 100) : off;
        $('#gia').textContent = vnd(unit); $('#nhan-si').hidden = !si;
        $('#gia-cu').textContent = was ? vnd(was) : ''; $('#giam').textContent = '-' + cut + '%'; $('#giam').hidden = !cut;
        $('#tam-tinh').textContent = vnd(unit == null ? null : unit * n());
        $('#gia-si').hidden = v.price == null || !v.tiers.length;
        $('#si-zalo').dataset.zalo = askSi(p, lineName(p, size));
        const steps = [{ qty: 1, price: v.price }, ...v.tiers];
        $('#muc-si').innerHTML = steps.map((t, i) => { const on = n() >= t.qty && (!steps[i + 1] || n() < steps[i + 1].qty), to = steps[i + 1] && steps[i + 1].qty - 1; return `<button type="button" data-muc="${t.qty}" aria-pressed="${on}"><span>${!to ? 'Từ ' + num(t.qty) : to === t.qty ? num(to) : num(t.qty) + ' - ' + num(to)}</span><strong>${vnd(t.price)}</strong></button>`; }).join('');
        $('#goi-y-si').textContent = hint(v, n());
        $('#dat-zalo').dataset.zalo = `Chào ${SHOP.name}, tôi muốn đặt:\n- ${p.ma ? p.ma + ' ' : ''}${lineName(p, size)} x ${n()}` + (v.price == null ? '\nNhờ cửa hàng báo giá.' : `\nĐơn giá: ${vnd(unit)}${si ? ' (giá sỉ)' : ''}\nTạm tính: ${vnd(unit * n())}`);
        $$('#sizes button').forEach((b) => { const on = b.dataset.size === size; b.className = 'btn ' + (on ? 'btn-primary' : 'btn-outline-secondary'); b.setAttribute('aria-pressed', on); });
      };
      if (p.sizes.length) $('#sizes').innerHTML = p.sizes.map((z) => `<button type="button" data-size="${esc(z.name)}">${esc(z.name)}</button>`).join(''); else $('#hang-size').hidden = true;
      $('#sizes').addEventListener('click', (e) => { const b = e.target.closest('[data-size]'); if (b) { size = b.dataset.size; draw(); } });
      $('#muc-si').addEventListener('click', (e) => { const b = e.target.closest('[data-muc]'); if (b) { qty.value = b.dataset.muc; draw(); $(`#muc-si [data-muc="${b.dataset.muc}"]`).focus(); } });
      $('#giam-sl').addEventListener('click', () => { qty.value = Math.max(1, n() - 1); draw(); });
      $('#tang-sl').addEventListener('click', () => { qty.value = Math.min(MAX_QTY, n() + 1); draw(); });
      qty.addEventListener('input', draw); qty.addEventListener('change', () => { qty.value = n(); draw(); });
      if (p.price == null) $$('[data-mua]').forEach((e) => { e.hidden = true; });
      $('#them-gio').addEventListener('click', () => { addCart(p.id, size, n()); toast('Đã thêm vào giỏ hàng.', ['Xem giỏ', URLS.checkout]); });
      $('#mua-ngay').addEventListener('click', () => { addCart(p.id, size, n()); location.href = URLS.checkout; });
      draw(); badges();
    },

    /* ---------- Đặt hàng ---------- */
    checkout() {
      const form = $('#form-dat'), code = params.get('don');
      const done = code && store.get('orders', []).find((o) => o.code === code);
      if (done) return showDone(done);
      $('#tinh').innerHTML = ['Tây Ninh', 'TP. Hồ Chí Minh', 'An Giang', 'Bắc Ninh', 'Cà Mau', 'Cao Bằng', 'Cần Thơ', 'Đà Nẵng', 'Đắk Lắk', 'Điện Biên', 'Đồng Nai', 'Đồng Tháp', 'Gia Lai', 'Hà Nội', 'Hà Tĩnh', 'Hải Phòng', 'Huế', 'Hưng Yên', 'Khánh Hòa', 'Lai Châu', 'Lạng Sơn', 'Lào Cai', 'Lâm Đồng', 'Nghệ An', 'Ninh Bình', 'Phú Thọ', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị', 'Sơn La', 'Thái Nguyên', 'Thanh Hóa', 'Tuyên Quang', 'Vĩnh Long'].map((x) => `<option>${x}</option>`).join('');
      const saved = store.get('khach', {});
      ['ten', 'sdt', 'email', 'xa', 'diachi'].forEach((k) => { if (saved[k] && !form.elements[k].value) form.elements[k].value = saved[k]; });
      if (saved.tinh) form.elements.tinh.value = saved.tinh;
      const ship = () => form.elements.nhan.value === 'ship';
      const draw = () => {
        const ls = cartLines(), n = ls.reduce((a, l) => a + l.q, 0);
        $('#so-mon').textContent = n; $('#gio-trong').hidden = ls.length > 0; $('#gui-don').disabled = !ls.length;
        $('#dong').innerHTML = ls.map((l, i) => `<div class="line"><img src="${pic(l.p)}" alt=""><div class="flex-grow-1"><div class="d-flex justify-content-between gap-2"><a href="${esc(l.p.url)}?size=${encodeURIComponent(l.size)}">${esc(l.label)}</a><button type="button" class="btn btn-sm del" data-del="${i}" aria-label="Xoá ${esc(l.label)}"><i class="bi bi-x-lg"></i></button></div><div class="small text-secondary mt-1">${l.unit < l.v.price ? `<s>${vnd(l.v.price)}</s> <strong class="text-success">${vnd(l.unit)}</strong> <span class="badge text-bg-success">Giá sỉ</span>` : vnd(l.unit)}</div>${hint(l.v, l.q) ? `<div class="small si">${hint(l.v, l.q)}</div>` : ''}<div class="d-flex justify-content-between align-items-center mt-2"><div class="input-group input-group-sm qty"><button type="button" class="btn btn-light border" data-step="-1" data-i="${i}" aria-label="Giảm">−</button><input class="form-control text-center" inputmode="numeric" value="${l.q}" data-qty="${i}" aria-label="Số lượng"><button type="button" class="btn btn-light border" data-step="1" data-i="${i}" aria-label="Tăng">+</button></div><strong class="price">${vnd(l.sum)}</strong></div></div></div>`).join('');
        $$('[data-tong]').forEach((e) => { e.textContent = vnd(total(ls)); });
        $('#phi').textContent = ship() ? 'Báo khi xác nhận đơn' : '0đ';
      };
      const setQ = (i, q) => { const c = getCart(); c[i].q = Math.min(MAX_QTY, Math.max(1, q || 1)); setCart(c); draw(); };
      $('#dong').addEventListener('click', (e) => {
        const d = e.target.closest('[data-del]'), s = e.target.closest('[data-step]');
        if (d) { const c = getCart(); c.splice(+d.dataset.del, 1); setCart(c); draw(); }
        if (s) setQ(+s.dataset.i, getCart()[+s.dataset.i].q + +s.dataset.step);
      });
      $('#dong').addEventListener('change', (e) => { if (e.target.dataset.qty) setQ(+e.target.dataset.qty, parseInt(e.target.value, 10)); });
      const mode = () => {
        const s = ship(), v = $('#vat').checked;
        $('#kv-diachi').hidden = !s; $$('#kv-diachi input, #kv-diachi select').forEach((i) => { i.disabled = !s; });
        $('#kv-vat').hidden = !v; $$('#kv-vat input').forEach((i) => { i.disabled = !v; }); draw();
      };
      form.addEventListener('change', (e) => { if (e.target.name === 'nhan' || e.target.id === 'vat') mode(); });
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const ls = cartLines(); if (!ls.length || !valid(form)) return;
        const d = Object.fromEntries(new FormData(form)); d.sdt = tel(d.sdt);
        store.set('khach', { ...saved, ten: d.ten, sdt: d.sdt, email: d.email, ...(ship() ? { tinh: d.tinh, xa: d.xa, diachi: d.diachi } : {}) });
        const b = $('#gui-don'), err = $('#gui-loi'); err.hidden = true; b.disabled = true; b.textContent = 'Đang gửi...';
        const res = await post(URLS.order, { ...d, vat: $('#vat').checked, items: ls.map((l) => ({ id: l.id, size: l.size, q: l.q })) });
        b.disabled = false; b.textContent = 'Gửi đơn hàng';
        if (!res.ok) { err.textContent = res.errors.join(' '); err.hidden = false; return; }
        const o = { ...res.order, time: new Date().toISOString(), ten: d.ten.trim(), sdt: d.sdt, nhan: ship() ? 'Giao tận nơi' : 'Nhận tại cửa hàng', diachi: ship() ? res.order.diachi : SHOP.address, thanhtoan: d.tt, ghichu: d.ghichu || '' };
        track('purchase', { transaction_id: o.code, currency: 'VND', value: o.total, items: ls.map((l) => gaItem(l.p, l.unit, l.q, l.size)) });
        store.set('orders', [o, ...store.get('orders', [])].slice(0, 50)); setCart([]);
        try { history.replaceState(null, '', location.pathname + '?don=' + o.code); } catch (x) { /* file:// */ }
        showDone(o); window.scrollTo(0, 0);
      });
      mode();
      const first = cartLines();
      if (first.length) track('begin_checkout', { currency: 'VND', value: total(first), items: first.map((l) => gaItem(l.p, l.unit, l.q, l.size)) });
    },

    /* ---------- Đơn đã đặt ---------- */
    orders() {
      if (CFG.user) return;
      const os = store.get('orders', []);
      $('#chua-co').hidden = os.length > 0;
      $('#ds-don').innerHTML = os.map((o) => `<article class="card mb-3"><div class="card-body p-4"><div class="d-flex flex-wrap justify-content-between gap-2 mb-2"><h2 class="h5 mb-0">Đơn ${esc(o.code)}</h2><span class="text-secondary">${new Date(o.time).toLocaleString('vi-VN')}</span></div><ul class="mb-3">${o.items.map((i) => `<li>${i.ma ? esc(i.ma) + ' ' : ''}${esc(i.name)} x ${i.q}: ${vnd(i.sum)}${i.retail ? ` (giá sỉ ${vnd(i.unit)})` : ''}</li>`).join('')}</ul><div class="d-flex flex-wrap justify-content-between align-items-center gap-3"><span>${esc(o.nhan)}: ${esc(o.diachi)}<br>Tổng tiền hàng: <strong class="price">${vnd(o.total)}</strong></span><a class="btn btn-zalo" href="${zaloUrl()}" target="_blank" rel="noopener" data-zalo="${esc(orderText(o))}">Hỏi đơn này qua Zalo</a></div></div></article>`).join('');
    },

    /* ---------- Liên hệ ---------- */
    contact(quote) {
      const f = $('#form-lh');
      f.addEventListener('submit', async (e) => {
        e.preventDefault(); if (!valid(f)) return;
        const d = Object.fromEntries(new FormData(f)); d.sdt = tel(d.sdt);
        const b = $('button.btn-lg', f), err = $('#gui-loi'); err.hidden = true; b.disabled = true;
        const res = await post(URLS.message, d); b.disabled = false;
        if (!res.ok) { err.textContent = res.errors.join(' '); err.hidden = false; return; }
        track('generate_lead', { loai_form: quote ? 'bao_gia_si' : 'lien_he' });
        f.hidden = true; $('#lh-xong').hidden = false;
        $('#lh-tieude').textContent = quote ? 'Đã gửi yêu cầu báo giá sỉ' : 'Đã gửi lời nhắn';
        $('#lh-loi').textContent = `Cảm ơn ${d.ten}. Cửa hàng sẽ ${quote ? 'gửi báo giá sỉ' : 'liên hệ lại'} qua số ${d.sdt}.`;
        $('#lh-nut').hidden = true;
      });
      $('#lh-lai').addEventListener('click', () => { ['nd', 'sp', 'sl'].forEach((k) => { if (f.elements[k]) f.elements[k].value = ''; }); f.classList.remove('was-validated'); f.hidden = false; $('#lh-xong').hidden = true; });
    },

    /* ---------- Nhận báo giá sỉ ---------- */
    wholesale() {
      const f = $('#form-lh'), p = find(params.get('sp')), saved = store.get('khach', {});
      ['ten', 'sdt', 'email'].forEach((k) => { if (saved[k]) f.elements[k].value = saved[k]; });
      if (p) f.elements.sp.value = `${p.ma ? p.ma + ' ' : ''}${p.name}`;
      pages.contact(true);
    },

    /* ---------- Yêu thích ---------- */
    wishlist() {
      const picked = new Set(getWish().filter((id) => find(id).price != null));
      const draw = () => {
        const ps = getWish().map(find), sel = ps.filter((p) => picked.has(p.id));
        $('#yt-co').hidden = !ps.length; $('#yt-trong').hidden = ps.length > 0;
        $('#yt-ds').innerHTML = ps.map((p) => `<div class="wish-row"><input class="form-check-input" type="checkbox" value="${p.id}" ${picked.has(p.id) ? 'checked' : ''} ${p.price == null ? 'disabled' : ''} aria-label="Chọn ${esc(p.name)}"><a href="${esc(p.url)}" class="pic"><img src="${pic(p)}" alt=""></a><div class="info"><a class="fw-bold fs-5" href="${esc(p.url)}">${esc(p.name)}</a><div class="text-secondary">${esc(catOf(p.cat).name)}</div></div><div class="gia"><span class="price fs-5">${vnd(p.price)}</span>${offOf(p) ? `<div><s class="old">${vnd(p.old)}</s> <strong class="text-danger small">-${offOf(p)}%</strong></div>` : ''}</div>${p.price != null ? `<button type="button" class="btn btn-outline-primary" data-add="${p.id}">Thêm vào giỏ</button>` : `<a class="btn btn-zalo" href="${zaloUrl()}" target="_blank" rel="noopener" data-zalo="Tôi muốn hỏi giá: ${esc(p.name)}">Hỏi giá</a>`}<button type="button" class="btn fs-4 p-2" data-wish="${p.id}"><i class="bi bi-heart-fill text-danger"></i></button></div>`).join('');
        const can = ps.filter((p) => p.price != null);
        $('#yt-tatca').checked = can.length > 0 && sel.length === can.length;
        $('#yt-sl').textContent = sel.length;
        $('#yt-tk').textContent = vnd(sel.reduce((a, p) => a + (offOf(p) ? p.old - p.price : 0), 0));
        $('#yt-tong').textContent = vnd(sel.reduce((a, p) => a + p.price, 0));
        $('#yt-dat').disabled = !sel.length;
        $('#yt-zalo').dataset.zalo = 'Tôi quan tâm:\n' + (sel.length ? sel : ps).map((p) => '- ' + p.name).join('\n');
        badges();
      };
      $('#yt-ds').addEventListener('change', (e) => { if (e.target.checked) picked.add(e.target.value); else picked.delete(e.target.value); draw(); });
      $('#yt-tatca').addEventListener('change', (e) => { picked.clear(); if (e.target.checked) getWish().forEach((id) => { if (find(id).price != null) picked.add(id); }); draw(); });
      $('#yt-bo').addEventListener('click', () => { setWish(getWish().filter((id) => !picked.has(id))); picked.clear(); draw(); });
      $('#yt-dat').addEventListener('click', () => { getWish().filter((id) => picked.has(id)).forEach((id) => { if (!getCart().some((l) => l.id === id)) addCart(id); }); location.href = URLS.checkout; });
      const more = () => { $('#goi-y-them').innerHTML = grid(PRODUCTS.filter((p) => !getWish().includes(p.id)).sort((a, b) => b.reviews - a.reviews).slice(0, 5)); };
      document.addEventListener('wish', () => { getWish().forEach((id) => { if (!$(`#yt-ds input[value="${id}"]`) && find(id).price != null) picked.add(id); }); [...picked].forEach((id) => { if (!getWish().includes(id)) picked.delete(id); }); more(); draw(); });
      more(); draw();
    }
  };

  const tel = (s) => String(s).replace(/[\s.\-]/g, '').replace(/^\+84/, '0');
  function valid(f) {
    const p = f.elements.sdt; p.setCustomValidity(/^0\d{9}$/.test(tel(p.value)) ? '' : 'sai');
    p.oninput = () => p.setCustomValidity(/^0\d{9}$/.test(tel(p.value)) ? '' : 'sai');
    $$('input[required], textarea[required]', f).forEach((i) => { if (i.type !== 'tel' && i.type !== 'radio' && !i.disabled) { const c = () => i.setCustomValidity(i.value.trim() ? '' : 'trống'); c(); i.oninput = c; } });
    f.classList.add('was-validated');
    const bad = $$('input, select, textarea', f).find((i) => i.willValidate && !i.checkValidity());
    if (bad) { bad.focus(); return false; }
    return true;
  }
  async function post(url, data) {
    const lost = { ok: false, errors: ['Chưa gửi được, có thể do mạng. Vui lòng thử lại hoặc nhắn Zalo ' + SHOP.phone_show + '.'] };
    try {
      const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
      const j = await r.json();
      return j && (j.ok === true || Array.isArray(j.errors)) ? j : lost;
    } catch (e) { return lost; }
  }
  const orderText = (o) => [`ĐƠN HÀNG ${o.code}`, `Họ tên: ${o.ten}`, `Điện thoại: ${o.sdt}`, `${o.nhan}: ${o.diachi}`, `Thanh toán: ${o.thanhtoan}`, ...o.items.map((i) => `- ${i.ma ? i.ma + ' ' : ''}${i.name} x ${i.q}: ${vnd(i.sum)}${i.retail ? ` (giá sỉ ${vnd(i.unit)})` : ''}`), `Tổng tiền hàng: ${vnd(o.total)}`, o.hoadon && `Xuất hóa đơn: ${o.hoadon}`, o.ghichu && `Ghi chú: ${o.ghichu}`].filter(Boolean).join('\n');
  function showDone(o) {
    $('#dat-hang').hidden = true; $('#xong').hidden = false;
    $('#xong-tieude').textContent = 'Đã nhận đơn hàng';
    $('#xong-loi').textContent = `Cảm ơn ${o.ten}. Nhân viên sẽ gọi số ${o.sdt} để xác nhận đơn và phí giao hàng.`;
    $('#xong-text').textContent = orderText(o); $('#xong-zalo').dataset.zalo = orderText(o);
    $('#xong-zalo').textContent = 'Nhắn Zalo về đơn này';
  }

  try { PRODUCTS = await (await fetch(URLS.catalog)).json(); } catch (e) { return; }
  PRODUCTS.forEach((p) => {
    // Máy chủ bỏ ô trống cho nhẹ, điền lại giá trị mặc định.
    ['type', 'sub', 'images', 'sizes', 'tiers'].forEach((k) => { p[k] = p[k] || []; });
    ['old', 'off', 'reviews'].forEach((k) => { p[k] = p[k] || 0; });
    p.catName = (catOf(p.cat) || {}).name || ''; p.cat = p.cat || ''; p.ma = p.ma || '';
    p.sizes.forEach((z) => { z.tiers = z.tiers || []; }); });
  initShared();
  const page = root && pages[root.dataset.mtPage]; if (page) page();
  badges();
})(window.drupalSettings || {});

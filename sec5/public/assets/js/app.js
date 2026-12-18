(() => {
  // เมนู hamburger
  const burger = document.getElementById('burger'), drawer = document.getElementById('drawer');
  burger?.addEventListener('click', () => {
    drawer.hidden = !drawer.hidden;
    burger.setAttribute('aria-expanded', String(!drawer.hidden));
  });

  // กล่องยืนยันการลบ: ฟอร์มที่มี data-confirm จะถามก่อนส่ง
  const modal = document.getElementById('confirm');
  const ctext = document.getElementById('confirm-text'), dflt = ctext.textContent;
  let pending = null;
  document.addEventListener('submit', e => {
    if (e.target.hasAttribute('data-confirm')) {
      e.preventDefault(); pending = e.target;
      ctext.textContent = e.target.dataset.confirm || dflt;   // ข้อความเฉพาะฟอร์ม (เช่น นำออกจากทีม) หรือข้อความเริ่มต้น
      modal.hidden = false;
    }
  });
  document.getElementById('confirm-no').addEventListener('click', () => { modal.hidden = true; pending = null; });
  document.getElementById('confirm-yes').addEventListener('click', () => { modal.hidden = true; pending?.submit(); });

  // แท็บในหน้าทีม
  document.querySelectorAll('[data-tab]').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('[data-tab]').forEach(b => b.classList.toggle('active', b === btn));
    document.querySelectorAll('[data-panel]').forEach(p => p.hidden = p.dataset.panel !== btn.dataset.tab);
  }));

  // ฟอร์มสมาชิก: ตำแหน่งดึงจาก role ของเจ้าหน้าที่ที่เลือก (อ่านอย่างเดียว)
  const staff = document.getElementById('staff'), pos = document.getElementById('pos');
  if (staff && pos) {
    const sync = () => { pos.value = staff.selectedOptions[0]?.dataset.role || ''; };
    staff.addEventListener('change', sync); sync();
  }

  // หน้าสร้างการส่งทีม: ค้นหา incident + สรุปที่เลือก
  const incSearch = document.getElementById('incSearch');
  incSearch?.addEventListener('input', () => {
    const q = incSearch.value.trim().toLowerCase();
    document.querySelectorAll('[data-inc]').forEach(el => { el.hidden = !!q && !el.dataset.inc.toLowerCase().includes(q); });
  });
  const dform = document.getElementById('dispatchForm');
  if (dform) {
    const sum = document.getElementById('summary'), go = document.getElementById('goReview');
    const upd = () => {
      const inc = dform.querySelector('input[name=incident_id]:checked');
      const n = dform.querySelectorAll('input[name="team_ids[]"]:checked').length;
      sum.textContent = 'เลือกแล้ว ' + n + ' ทีม' + (inc ? ' · ' + inc.dataset.code : '');
      go.disabled = !(inc && n > 0);
    };
    dform.addEventListener('change', upd); upd();
  }
})();

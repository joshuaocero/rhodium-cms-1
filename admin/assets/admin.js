// Modal helpers
function openModal(id) {
  document.getElementById(id).classList.add('open');
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
  }
});

// Image preview on file input change
document.addEventListener('change', (e) => {
  if (e.target.type !== 'file') return;
  const previewId = e.target.dataset.preview;
  if (!previewId) return;
  const preview = document.getElementById(previewId);
  if (!preview) return;
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (ev) => { preview.src = ev.target.result; preview.style.display = 'block'; };
  reader.readAsDataURL(file);
});

// Confirm delete
function confirmDelete(form, msg) {
  if (!confirm(msg || 'Delete this item? This cannot be undone.')) return false;
  form.submit();
  return true;
}

// Category accordion toggle
document.addEventListener('click', (e) => {
  const hd = e.target.closest('.category-hd');
  if (!hd) return;
  const bd = hd.nextElementSibling;
  if (bd && bd.classList.contains('category-bd')) {
    const isOpen = bd.style.display !== 'none';
    bd.style.display = isOpen ? 'none' : 'block';
    hd.querySelector('.toggle-icon').textContent = isOpen ? '▸' : '▾';
  }
});

// Auto-slug: convert title to anchor_id
function slugify(str) {
  return str.toLowerCase().trim()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/\s+/g, '-')
    .replace(/-+/g, '-');
}

const titleInput  = document.getElementById('service-title');
const anchorInput = document.getElementById('service-anchor');
if (titleInput && anchorInput) {
  let userEdited = anchorInput.value.length > 0;
  anchorInput.addEventListener('input', () => { userEdited = true; });
  titleInput.addEventListener('input', () => {
    if (!userEdited) anchorInput.value = slugify(titleInput.value);
  });
}

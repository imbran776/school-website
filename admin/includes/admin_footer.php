  </main><!-- end admin-content -->
</div><!-- end admin-layout -->

<script>
const hamburger = document.getElementById('hamburger');
const sidebar   = document.getElementById('sidebar');
const overlay   = document.createElement('div');
overlay.style.cssText = 'display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:99';
document.body.appendChild(overlay);

function toggleSidebar() {
  const open = sidebar.classList.toggle('open');
  overlay.style.display = open ? 'block' : 'none';
}
hamburger?.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.style.display='none'; });

// Auto-hide alerts
document.querySelectorAll('.alert').forEach(el => {
  setTimeout(() => { el.style.opacity='0'; el.style.transition='opacity 0.5s'; setTimeout(()=>el.remove(),500); }, 5000);
});

// Image preview
document.querySelectorAll('input[type="file"]').forEach(input => {
  input.addEventListener('change', function() {
    const preview = document.getElementById(this.dataset.preview);
    if (!preview) return;
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.parentElement.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });
});
</script>
</body>
</html>

    </div><!-- /.content -->
  </main>
</div><!-- /.admin-wrap -->

<script>
  const aside = document.getElementById('aside');
  const backdrop = document.getElementById('backdrop');
  const show = document.getElementById('showAside');
  const hide = document.getElementById('hideAside');

  function openAside() {
    aside.classList.add('open');
    backdrop.classList.add('show');
  }
  function closeAside() {
    aside.classList.remove('open');
    backdrop.classList.remove('show');
  }
  show && show.addEventListener('click', openAside);
  hide && hide.addEventListener('click', closeAside);
  backdrop && backdrop.addEventListener('click', closeAside);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

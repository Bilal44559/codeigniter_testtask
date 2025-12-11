</div> <!-- .container -->
<div class="footer">© <?= date('Y') ?> Secure Upload — Simple & Secure</div>

<script>
/* small JS: show image preview before upload */
document.addEventListener('DOMContentLoaded', function(){
  var fileInput = document.querySelector('input[type=file]');
  if(!fileInput) return;
  var previewImg = document.getElementById('preview-img');
  fileInput.addEventListener('change', function(e){
    var f = e.target.files[0];
    if(!f) { if(previewImg) previewImg.src=''; return; }
    if(!f.type.startsWith('image/')) return;
    var reader = new FileReader();
    reader.onload = function(ev){ if(previewImg) previewImg.src = ev.target.result; };
    reader.readAsDataURL(f);
  });
});
</script>
</body>
</html>

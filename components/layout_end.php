  </main>
</div>

<div id="toast" class="fixed top-4 right-4 z-50 hidden">
  <div id="toastBody" class="px-4 py-3 rounded-xl shadow-soft bg-gray-900 text-white text-sm"></div>
</div>

<script>
  window.showToast = function(message){
    const wrap = document.getElementById('toast');
    const body = document.getElementById('toastBody');
    if(!wrap || !body) return;
    body.textContent = message;
    wrap.classList.remove('hidden');
    setTimeout(()=>wrap.classList.add('hidden'), 2500);
  }

  window.attachLoading = function(formId, btnSelector){
    const form = document.getElementById(formId);
    if(!form) return;
    form.addEventListener('submit', function(){
      const btn = btnSelector ? form.querySelector(btnSelector) : form.querySelector('button[type="submit"],input[type="submit"]');
      if(!btn) return;
      btn.disabled = true;
      btn.dataset.oldText = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Please wait';
    });
  }

  window.confirmDelete = function(message){
    return window.confirm(message || 'Are you sure you want to delete?');
  }
</script>

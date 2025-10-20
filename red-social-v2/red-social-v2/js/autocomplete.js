// JS autocompletado seguro para mensajes privados (compatible CSP)
document.addEventListener('DOMContentLoaded', function() {
  const input      = document.getElementById('destinatario');
  const hiddenId   = document.getElementById('destinatario_id');
  const box        = document.getElementById('suggestions');
  let debounce, selectedIndex = -1, results = [];

  input.addEventListener('input', function() {
    hiddenId.value = ""; // limpiar si se cambia manualmente
    const q = input.value.trim();
    box.innerHTML = "";
    box.style.display = "none";
    selectedIndex = -1;
    results = [];
    if (q.length < 2) return;
    clearTimeout(debounce);
    debounce = setTimeout(function() {
      fetch('mensajes.php?autocomplete=1&q=' + encodeURIComponent(q))
        .then(r=>r.json())
        .then(json => {
          if (!Array.isArray(json) || !json.length) return;
          results = json;
          box.innerHTML = json.map((x,i) => `<div class="autocomplete-suggestion" data-idx="${i}" data-id="${x.id}">${x.label}</div>`).join('');
          box.style.display = "block";
        });
    }, 200);
  });

  // Seleccionar opción con click
  box.addEventListener('mousedown', function(e) {
    if (e.target.classList.contains('autocomplete-suggestion')) {
      selectOption(+e.target.dataset.idx);
      e.preventDefault();
    }
  });

  // Flechas y enter para elegir sugerencia
  input.addEventListener('keydown', function(e) {
    if (!results.length) return;
    if (e.key === 'ArrowDown') {
      selectedIndex = Math.min(selectedIndex + 1, results.length - 1);
      highlight();
      e.preventDefault();
    }
    else if (e.key === 'ArrowUp') {
      selectedIndex = Math.max(selectedIndex - 1, 0);
      highlight();
      e.preventDefault();
    }
    else if (e.key === 'Enter') {
      if (selectedIndex >= 0) {
        selectOption(selectedIndex);
        e.preventDefault();
      }
    }
  });

  function highlight() {
    const nodes = box.querySelectorAll('.autocomplete-suggestion');
    nodes.forEach((n,i)=>n.classList.toggle('autocomplete-selected', i===selectedIndex));
  }
  function selectOption(idx) {
    if (!results[idx]) return;
    input.value = results[idx].label;
    hiddenId.value = results[idx].id;
    box.innerHTML = "";
    box.style.display = "none";
  }

  // Cierra sugerencias si haces click fuera
  document.addEventListener('mousedown', function(e){
    if (!box.contains(e.target) && e.target !== input) {
      box.innerHTML = "";
      box.style.display = "none";
    }
  });

  // Antes de enviar, asegúrate que el destinatario es válido
  document.getElementById('msgForm').addEventListener('submit', function(e){
    if (!hiddenId.value) {
      e.preventDefault();
      alert('Debes seleccionar un destinatario válido de la lista.');
    }
  });
});

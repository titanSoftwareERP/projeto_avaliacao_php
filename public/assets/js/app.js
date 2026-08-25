document.querySelectorAll("[data-confirmar]").forEach(function (formulario) {
  formulario.addEventListener("submit", function (evento) {
    if (!window.confirm(formulario.dataset.confirmar)) {
      evento.preventDefault();
    }
  });
});

setTimeout(function () {
  document.querySelectorAll(".alerta").forEach(function (alerta) {
    alerta.style.opacity = "0";
    alerta.style.transition = "opacity .3s";
    
    setTimeout(function () {
      alerta.remove();
    }, 300);
  });
}, 5000);

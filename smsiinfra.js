/* SMSI Infra plugin – comportement menu latéral (noop prototype) */
document.addEventListener('DOMContentLoaded', function () {
  // Ajoute une classe sur le conteneur de menu plugin pour cibler notre CSS
  var navs = document.querySelectorAll('[data-plugin="smsiinfra"]');
  navs.forEach(function (el) { el.classList.add('plugin-smsiinfra-menu'); });
});

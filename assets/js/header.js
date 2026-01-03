document.addEventListener('DOMContentLoaded', function() {
  // select all parent menu items with children
  const parents = document.querySelectorAll('.menu-item-has-children > a');

  parents.forEach(function(parentLink){
    parentLink.addEventListener('click', function(e){
      const parentLi = this.parentElement;

      // prevent default link behavior
      e.preventDefault();

      // toggle open class
      parentLi.classList.toggle('open');
    });
  });
});


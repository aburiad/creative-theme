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

fetch(creativeData.rest_url, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-WP-Nonce': creativeData.nonce
  },
  body: JSON.stringify({
    creative_header_layout_option: 'layout-2',
    header_enabled: true
  })
});

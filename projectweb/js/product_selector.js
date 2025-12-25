function changeImage(element) {

              var main_prodcut_image = document.getElementById('main_product_image');
              main_prodcut_image.src = element.src;
              
        
        }

(function($) {
  showSwal = function(type) {
    'use strict';
     if (type === 'success-message') {
      swal({
        title: 'Congratulations!',
        text: 'You entered the correct answer',
        type: 'success',
        button: {
          text: "Continue",
          value: true,
          visible: true,
          className: "btn btn-primary"
        }
      })

    }else{
        swal("Error occured !");
    } 
  }

})(jQuery);
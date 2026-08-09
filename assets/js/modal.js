(function(){
    function closeModal(modal) {
        if ( modal ) {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            document.querySelectorAll('.ehba-booking-button[aria-controls="' + modal.id + '"]').forEach(function(button){
                button.setAttribute('aria-expanded', 'false');
            });
        }
    }

    document.addEventListener('click', function(e){
        var target = e.target.closest('[data-ehba-modal]');
        if(target){
            e.preventDefault();
            var id = target.getAttribute('data-ehba-modal');
            var modal = document.getElementById(id);
            if(modal){
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
                var focusable = modal.querySelector('[data-close]') || modal.querySelector('button, a');
                if(focusable){ focusable.focus(); }
            }
        }

        var close = e.target.closest('[data-ehba-modal-close]');
        if(close){
            var modal = close.closest('.ehba-modal');
            closeModal(modal);
        }
    });

    document.addEventListener('keydown', function(e){
        if ( 'Escape' === e.key || 'Esc' === e.key ) {
            var openModal = document.querySelector('.ehba-modal.open');
            if ( openModal ) {
                closeModal(openModal);
            }
        }
    });
})();
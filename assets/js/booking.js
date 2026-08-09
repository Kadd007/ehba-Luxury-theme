(function(){
    document.addEventListener('DOMContentLoaded', function(){
        function setBookingModalContent(modal, content) {
            var shell = modal.querySelector('.ehba-amelia-booking-shell');
            if ( shell ) {
                shell.innerHTML = content;
            }
        }

        function loadBookingContent(params, modal) {
            if ( ! window.ehba || ! ehba.ajax_url ) {
                return;
            }

            var shell = modal.querySelector('.ehba-amelia-booking-shell');
            if ( shell ) {
                shell.innerHTML = '<p>' + ( window.ehba && ehba.loading_text ? ehba.loading_text : 'Loading booking details...' ) + '</p>';
            }

            var body = 'action=ehba_get_amelia_booking_content&nonce=' + encodeURIComponent( ehba.nonce );
            if ( typeof params === 'object' && params !== null ) {
                if ( params.ehba_service_id ) {
                    body += '&ehba_service_id=' + encodeURIComponent( params.ehba_service_id );
                }
                if ( params.amelia_service_id ) {
                    body += '&amelia_service_id=' + encodeURIComponent( params.amelia_service_id );
                }
            } else if ( params ) {
                body += '&amelia_service_id=' + encodeURIComponent( params );
            }

            fetch( ehba.ajax_url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                },
                body: body,
            } ).then(function( response ) {
                return response.json();
            } ).then(function( data ) {
                if ( data && data.success && data.data.content ) {
                    setBookingModalContent( modal, data.data.content );
                } else {
                    showBookingError( modal );
                }
            } ).catch(function() {
                showBookingError( modal );
            });
        }

        function showBookingError(modal) {
            var shell = modal.querySelector('.ehba-amelia-booking-shell');
            if ( shell ) {
                shell.innerHTML = '<div class="ehba-booking-error"><p>' + (window.ehba && ehba.error_text ? ehba.error_text : 'We\'re unable to load appointments right now. Please try again or contact EHBA directly.') + '</p><button class="ehba-button secondary ehba-booking-retry" type="button">' + (window.ehba && ehba.retry_text ? ehba.retry_text : 'Retry') + '</button></div>';
                var retryButton = shell.querySelector('.ehba-booking-retry');
                if ( retryButton ) {
                    retryButton.addEventListener('click', function() {
                        var button = document.querySelector('.ehba-booking-button[aria-expanded="true"]');
                        if ( button ) {
                            var ameliaServiceId = button.getAttribute('data-ehba-amelia-service-id');
                            var ehbaServiceId = button.getAttribute('data-ehba-service-id');
                            loadBookingContent( { amelia_service_id: ameliaServiceId, ehba_service_id: ehbaServiceId }, modal );
                        }
                    });
                }
            }
        }

        function setButtonExpandedState(button, expanded) {
            if ( button ) {
                button.setAttribute( 'aria-expanded', expanded ? 'true' : 'false' );
            }
        }

        function closeBookingModal(modal) {
            if ( ! modal ) {
                return;
            }

            modal.classList.remove( 'open' );
            modal.setAttribute( 'aria-hidden', 'true' );
            document.body.style.overflow = '';
            document.querySelectorAll('.ehba-booking-button[aria-controls="' + modal.id + '"]').forEach(function(button){
                setButtonExpandedState(button, false);
            });
        }

        function openBookingModal(modal, button) {
            if ( ! modal ) {
                return;
            }

            modal.classList.add( 'open' );
            modal.setAttribute( 'aria-hidden', 'false' );
            document.body.style.overflow = 'hidden';
            setButtonExpandedState(button, true);
            var focusable = modal.querySelector( '[data-ehba-modal-close], button, a' );
            if ( focusable ) {
                focusable.focus();
            }
        }

        document.querySelectorAll('.ehba-booking-button').forEach(function(btn){
            btn.addEventListener('click', function(event){
                var targetId = btn.getAttribute('data-ehba-modal');
                if ( targetId ) {
                    event.preventDefault();
                    var modal = document.getElementById( targetId );
                    if ( modal ) {
                        openBookingModal(modal, btn);

                        var ameliaServiceId = btn.getAttribute('data-ehba-amelia-service-id');
                        var ehbaServiceId = btn.getAttribute('data-ehba-service-id');
                        loadBookingContent( { amelia_service_id: ameliaServiceId, ehba_service_id: ehbaServiceId }, modal );
                    }
                }
            });
        });

        document.addEventListener('click', function( event ) {
            if ( event.target.closest('[data-ehba-modal-close]') ) {
                var modal = event.target.closest('.ehba-modal');
                closeBookingModal(modal);
            }
        });
    });
})();
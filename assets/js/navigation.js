(function(){
    function closeMobileMenu(toggle, drawer){
        if(toggle){
            toggle.setAttribute('aria-expanded', 'false');
        }
        if(drawer){
            drawer.classList.remove('open');
            drawer.setAttribute('aria-hidden', 'true');
        }
        document.body.classList.remove('ehba-mobile-menu-open');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function(){
        var toggle = document.querySelector('.ehba-mobile-toggle');
        var drawer = document.querySelector('.ehba-mobile-menu');
        if(toggle && drawer){
            toggle.addEventListener('click', function(e){
                e.preventDefault();
                var isOpen = drawer.classList.contains('open');
                if(isOpen){
                    closeMobileMenu(toggle, drawer);
                } else {
                    drawer.classList.add('open');
                    drawer.setAttribute('aria-hidden', 'false');
                    toggle.setAttribute('aria-expanded', 'true');
                    document.body.classList.add('ehba-mobile-menu-open');
                    document.body.style.overflow = 'hidden';
                }
            });

            document.querySelectorAll('.ehba-mobile-close').forEach(function(closeButton){
                closeButton.addEventListener('click', function(e){
                    e.preventDefault();
                    closeMobileMenu(toggle, drawer);
                });
            });
        }

        document.addEventListener('click', function(e){
            if(!toggle || !drawer || !drawer.classList.contains('open')){
                return;
            }
            if(!drawer.contains(e.target) && !toggle.contains(e.target)){
                closeMobileMenu(toggle, drawer);
            }
        });

        window.addEventListener('resize', function(){
            if(window.innerWidth > 768){
                closeMobileMenu(toggle, drawer);
            }
        });

        var cartWrapper = document.querySelector('.ehba-cart-wrapper');
        var cartTrigger = cartWrapper ? cartWrapper.querySelector('[data-ehba-mini-cart-trigger]') : null;
        var miniCart = cartWrapper ? cartWrapper.querySelector('.ehba-mini-cart') : null;
        var cartCloseTimeout = null;

        var openMiniCart = function(){
            if(!miniCart || !cartTrigger){
                return;
            }
            miniCart.classList.add('open');
            cartTrigger.setAttribute('aria-expanded', 'true');
            miniCart.setAttribute('aria-hidden', 'false');
        };

        var closeMiniCart = function(){
            if(!miniCart || !cartTrigger){
                return;
            }
            miniCart.classList.remove('open');
            cartTrigger.setAttribute('aria-expanded', 'false');
            miniCart.setAttribute('aria-hidden', 'true');
        };

        var isTouchDevice = function(){
            return window.matchMedia('(hover: none), (pointer: coarse)').matches;
        };

        var handleCartClick = function(event){
            if(!miniCart || !cartTrigger){
                return;
            }
            if(window.innerWidth <= 768 || isTouchDevice()){
                event.preventDefault();
                if(miniCart.classList.contains('open')){
                    closeMiniCart();
                } else {
                    openMiniCart();
                }
            }
        };

        if(cartWrapper && cartTrigger && miniCart){
            cartTrigger.addEventListener('click', handleCartClick);

            cartWrapper.addEventListener('mouseenter', function(){
                if(window.innerWidth > 768 && !isTouchDevice()){
                    clearTimeout(cartCloseTimeout);
                    openMiniCart();
                }
            });

            cartWrapper.addEventListener('mouseleave', function(){
                if(window.innerWidth > 768 && !isTouchDevice()){
                    cartCloseTimeout = setTimeout(closeMiniCart, 200);
                }
            });

            document.addEventListener('click', function(event){
                if(miniCart.classList.contains('open') && !cartWrapper.contains(event.target)){
                    closeMiniCart();
                }
            });

            window.addEventListener('resize', function(){
                if(window.innerWidth > 768){
                    closeMiniCart();
                }
            });
        }
    });
})();
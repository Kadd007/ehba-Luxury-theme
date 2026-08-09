(function(){
    // EHBA main JS
    document.addEventListener('DOMContentLoaded', function(){
        var prefersReduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if(prefersReduce){
            document.documentElement.classList.add('reduced-motion');
        }

        var revealSelectors = [
            '.ehba-section',
            '.ehba-card',
            '.ehba-hero .hero-media',
            '.ehba-card-media',
            '.ehba-course-card-media',
            '.ehba-course-detail-media',
            '.ehba-article-media'
        ];
        var revealTargets = document.querySelectorAll(revealSelectors.join(','));

        revealTargets.forEach(function(el){
            el.classList.add('ehba-reveal');
            el.classList.add('is-visible');
            if(el.matches('.ehba-section')){
                el.classList.add('ehba-section-reveal');
            }
            if(el.matches('.ehba-hero .hero-media, .ehba-card-media, .ehba-course-card-media, .ehba-course-detail-media, .ehba-article-media')){
                el.classList.add('ehba-image-reveal');
            }
        });

        if(prefersReduce){
            revealTargets.forEach(function(el){
                el.classList.add('is-visible');
            });
            return;
        }

        if('IntersectionObserver' in window){
            var revealObserver = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if(entry.isIntersecting){
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            revealTargets.forEach(function(el){
                revealObserver.observe(el);
            });
        } else {
            revealTargets.forEach(function(el){
                el.classList.add('is-visible');
            });
        }

        var formSelectors = [ '.ehba-form', '.ehba-fluent-form form', '.fluentform', '.ff_form' ];
        var whatsappButton = document.querySelector('.ehba-whatsapp-float');
        var whatsappContext = whatsappButton ? whatsappButton.getAttribute( 'data-ehba-whatsapp-context' ) : '';
        var whatsappMessage = whatsappButton ? whatsappButton.getAttribute( 'data-ehba-whatsapp-message' ) : '';

        formSelectors.forEach( function( selector ) {
            document.querySelectorAll( selector ).forEach( function( form ) {
                if ( whatsappButton && ! form.querySelector( 'input[name="ehba_whatsapp_message"]' ) ) {
                    var messageInput = document.createElement( 'input' );
                    messageInput.type = 'hidden';
                    messageInput.name = 'ehba_whatsapp_message';
                    messageInput.value = whatsappMessage || '';
                    form.appendChild( messageInput );
                }

                if ( whatsappButton && ! form.querySelector( 'input[name="ehba_whatsapp_context"]' ) ) {
                    var contextInput = document.createElement( 'input' );
                    contextInput.type = 'hidden';
                    contextInput.name = 'ehba_whatsapp_context';
                    contextInput.value = whatsappContext || '';
                    form.appendChild( contextInput );
                }

                if ( typeof ehba !== 'undefined' && ehba.marketing_funnel && ! form.querySelector( 'input[name="ehba_marketing_funnel"]' ) ) {
                    var funnelInput = document.createElement( 'input' );
                    funnelInput.type = 'hidden';
                    funnelInput.name = 'ehba_marketing_funnel';
                    funnelInput.value = ehba.marketing_funnel;
                    form.appendChild( funnelInput );
                }

                if ( typeof ehba !== 'undefined' && ehba.marketing_stage && ! form.querySelector( 'input[name="ehba_marketing_stage"]' ) ) {
                    var stageInput = document.createElement( 'input' );
                    stageInput.type = 'hidden';
                    stageInput.name = 'ehba_marketing_stage';
                    stageInput.value = ehba.marketing_stage;
                    form.appendChild( stageInput );
                }
            } );
        } );
    });
})();
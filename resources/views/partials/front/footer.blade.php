@php
    $settings = \App\Support\SiteSettings::all();
    $socials = json_decode($settings['socials'] ?? '{}', true) ?: [];
    $domains = \App\Support\SiteSettings::domains();
@endphp

<footer class="footer">
    <div class="footer-primary">
        <div class="container">
            {{-- Intégration du composant Livewire --}}
            @livewire('front.newsletter-form')

            <div class="row">
                <div class="col-12 col-lg-3">
                    <div class="footer-widget-about">
                        <h2 class="footer-widget-title">À Propos - ONG Communautés Nature & Développement Durable (CNDD)</h2>
                        <p class="footer-widget-desc color-gray-400">
                            {{ Str::limit($settings['mission'] ?? 'Communautés Nature et Développement Durable (CNDD) œuvre pour un impact positif sur l\'environnement au Bénin.', 150) }}
                        </p>
                        <span>Protéger la nature, améliorer la vie.</span>
                        <ul class="social-icons list-unstyled mb-0">
                            @if(!empty($socials['fb'])) <li><a href="{{ $socials['fb'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook (nouvel onglet)"><i class="social-icon icon-facebook" aria-hidden="true"></i></a></li> @endif
                            @if(!empty($socials['tw'])) <li><a href="{{ $socials['tw'] }}" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter) (nouvel onglet)"><i class="social-icon icon-twitter" aria-hidden="true"></i></a></li> @endif
                            @if(!empty($socials['ln'])) <li><a href="{{ $socials['ln'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (nouvel onglet)"><i class="social-icon icon-linkedin" aria-hidden="true"></i></a></li> @endif
                        </ul><!-- /.social-icons -->
                    </div><!-- /.footer-widget-about -->
                </div><!-- /.col-lg-3 -->
                
                <div class="col-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h2 class="footer-widget-title">L'ONG</h2>
                        <nav aria-label="Liens : l'ONG">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('front.about') }}">À Propos</a></li>
                                <li><a href="{{ route('front.objectives') }}">Nos objectifs</a></li>
                                <li><a href="{{ route('front.team') }}">Équipe Dirigeante</a></li>
                                <li><a href="{{ route('front.blog.index') }}">Actualités</a></li>
                                <li><a href="{{ route('front.jobs.index') }}">Recrutement</a></li>
                            </ul>
                        </nav>
                    </div><!-- /.footer-widget-content -->
                </div><!-- /.col-lg-2 -->

                <div class="col-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h2 class="footer-widget-title">Domaines</h2>
                        <nav aria-label="Liens : domaines">
                            <ul class="list-unstyled">
                                @foreach($domains->take(6) as $domain)
                                    <li><a href="{{ route('front.domains.show', $domain->slug) }}">{{ $domain->title }}</a></li>
                                @endforeach
                            </ul>
                        </nav>
                    </div><!-- /.footer-widget-content -->
                </div><!-- /.col-lg-2 -->

                <div class="col-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h2 class="footer-widget-title">Ressources</h2>
                        <nav aria-label="Liens : ressources">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('front.reports') }}">Rapports d'activités</a></li>
                                <li><a href="{{ route('front.legal') }}">Documents Légaux</a></li>
                                <li><a href="{{ route('front.gallery') }}">Médiathèque</a></li>
                                <li><a href="{{ route('front.faq') }}">FAQ</a></li>
                                <li><a href="{{ route('front.partners') }}">Partenaires</a></li>
                                <li><a href="{{ route('front.testimonials') }}">Avis des communautés</a></li>
                                <li><a href="{{ route('front.events.index') }}">Événements</a></li>
                            </ul>
                        </nav>
                    </div><!-- /.footer-widget-content -->
                </div><!-- /.col-lg-2 -->

                <div class="col-6 col-lg-3">
                    <div class="footer-widget-contact">
                        <h2 class="footer-widget-title">Contacts Rapides</h2>
                        <p class="color-gray-400">Pour toute question ou demande de partenariat, contactez notre équipe.</p>
                        <ul class="contact-list list-unstyled">
                            @if(!empty($settings['contact_email']))
                            <li>
                                <a href="mailto:{{ $settings['contact_email'] }}">
                                    <i class="contact-icon icon-email" aria-hidden="true"></i> <span>{{ $settings['contact_email'] }}</span>
                                </a>
                            </li>
                            @endif
                            @if(!empty($settings['phone']))
                            <li>
                                <a href="tel:{{ preg_replace('/[^+0-9]/', '', $settings['phone']) }}">
                                    <i class="contact-icon icon-phone" aria-hidden="true"></i> <span>{{ $settings['phone'] }}</span>
                                </a>
                            </li>
                            @endif
                            <li>
                                <span class="contact-address">{{ $settings['address'] ?? 'Cotonou, République du Bénin' }}<br>{{ $settings['registration_number'] ?? '' }}</span>
                            </li>
                        </ul>
                    </div>
                </div><!-- /.col-lg-3 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.footer-primary -->
    
    <div class="footer-secondary">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex flex-column align-items-center text-center">
                    <button class="scroll-btn" id="scrollTopBtn" type="button">
                        <i class="btn-icon icon-arrow-up-long" aria-hidden="true"></i>
                        <span class="btn-text">Retour en haut</span>
                    </button>
                    <nav aria-label="Mentions légales et plan du site">
                        <ul class="list-unstyled footer-copyright-links d-flex flex-wrap justify-content-center">
                            <li><a href="{{ route('front.page.show', 'protection-des-donnees') }}">Protection des données</a></li>
                            <li><a href="{{ route('front.page.show', 'conditions-utilisation') }}">Conditions d'utilisation</a></li>
                            <li><a href="{{ route('front.page.show', 'politique-confidentialite') }}">Politique de confidentialité</a></li>
                            <li><a href="{{ route('front.sitemap') }}">Plan du site</a></li>
                        </ul>
                    </nav>
                    <div class="copyright-text">
                        <span>&copy; {{ date('Y') }} CNDD ONG. Tous droits réservés.</span>
                    </div>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.footer-secondary -->
</footer>
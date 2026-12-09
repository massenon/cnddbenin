<div>

    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">Notre équipe dirigeante</h1>
                    <p class="pagetitle-desc">Une équipe pluridisciplinaire engagée aux côtés des communautés pour transformer les défis environnementaux en opportunités.</p>
                    <nav aria-label="Fil d'Ariane">
                        <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Équipe</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="team-layout1 pb-80">
        <div class="container">
            <div class="row">
                @forelse($members as $member)
                <div class="col-sm-6 col-md-4 col-lg-4">
                    <div class="member">
                        <div class="member-img">
                            <img src="{{ $member->photo ? asset('storage/'.$member->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" alt="{{ $member->full_name }}" title="{{ $member->full_name }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                        </div>
                        <div class="member-info pt-0">
                            <div class="member-main-info">
                                <h2 class="member-name">{{ $member->full_name }}</h2>
                                <p class="member-title">{{ $member->designation->name ?? 'Membre CNDD' }}</p>
                            </div>
                            <p class="member-desc">{{ Str::limit($member->bio, 120) }}</p>
                            <ul class="social-icons justify-content-center list-unstyled mb-0">
                                @if(isset($member->social_links['facebook']) && $member->social_links['facebook'])
                                    <li><a href="{{ $member->social_links['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook de {{ $member->full_name }} (nouvel onglet)"><i class="icon-facebook" aria-hidden="true"></i></a></li>
                                @endif
                                @if(isset($member->social_links['twitter']) && $member->social_links['twitter'])
                                    <li><a href="{{ $member->social_links['twitter'] }}" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter) de {{ $member->full_name }} (nouvel onglet)"><i class="icon-twitter" aria-hidden="true"></i></a></li>
                                @endif
                                @if(isset($member->social_links['linkedin']) && $member->social_links['linkedin'])
                                    <li><a href="{{ $member->social_links['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn de {{ $member->full_name }} (nouvel onglet)"><i class="icon-linkedin" aria-hidden="true"></i></a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="h4 text-muted">Aucun membre pour le moment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

</div>
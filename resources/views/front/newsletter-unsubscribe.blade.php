@component('layouts.app')
<div>
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Newsletter</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="pt-80 pb-80">
      <div class="container">
        <div class="row">
          <div class="col-12 col-lg-6 offset-lg-3 text-center">
            @if($done)
              <div role="status" class="alert alert-success border-0 p-4">
                <h2 class="h4">Désinscription enregistrée</h2>
                <p class="mb-0">Si cette adresse figurait dans notre liste, elle ne recevra plus la newsletter de CNDD Bénin.</p>
              </div>
              <a href="{{ route('front.home') }}" class="btn btn-primary mt-30"><span>Retour à l'accueil</span></a>
            @else
              <h2 class="h4">Souhaitez-vous vous désinscrire ?</h2>
              <p class="mb-30">Vous ne recevrez plus nos actualités ni nos rapports d'impact. Vous pourrez vous réinscrire à tout moment depuis le pied de page du site.</p>
              <form method="POST" action="{{ \Illuminate\Support\Facades\URL::signedRoute('front.newsletter.unsubscribe.confirm', ['token' => $token]) }}">
                @csrf
                <button type="submit" class="btn btn-primary"><span>Confirmer la désinscription</span></button>
              </form>
              <p class="mt-30 mb-0"><a href="{{ route('front.home') }}">Non, rester abonné et retourner à l'accueil</a></p>
            @endif
          </div>
        </div>
      </div>
    </section>
</div>
@endcomponent

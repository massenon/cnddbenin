<div class="container">
    @section('page-title', 'Paramètres Système')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Paramètres</li>
        <li class="breadcrumb-item active">Système</li>
    @endsection
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-bottom">
                    <ul class="nav nav-underline card-header-tabs" id="settingsTab" role="tablist" wire:ignore>
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#general"><i class="fi fi-rr-settings me-1"></i> Général</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#appearance"><i class="fi fi-rr-palette me-1"></i> Branding</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#integrations"><i class="fi fi-rr-interconnect me-1"></i> SMTP & APIs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#backup"><i class="fi fi-rr-database me-1"></i> Backup</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="settingsTabContent">
                        
                        <!-- TAB 1: GENERAL -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel" wire:ignore.self>
                            <h5 class="mb-4 text-primary">Informations Institutionnelles</h5>
                            <form wire:submit.prevent="saveGeneral">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nom de l'ONG / Site</label>
                                        <input type="text" wire:model="website_name" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">URL du site</label>
                                        <input type="url" wire:model="website_url" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Slogan de l'ONG</label>
                                        <input type="text" wire:model="slogan" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Adresse de l'ONG</label>
                                        <input type="text" wire:model="address" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Email de contact</label>
                                        <input type="email" wire:model="contact_email" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Téléphone Officiel</label>
                                        <input type="text" wire:model="phone" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">N° Enregistrement (MISP)</label>
                                        <input type="text" wire:model="registration_number" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Mission</label>
                                        <textarea wire:model="mission" class="form-control" rows="2"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Vision</label>
                                        <textarea wire:model="vision" class="form-control" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Objectifs Stratégiques</label>
                                        <textarea wire:model="objectives" class="form-control" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="mt-4 border-top pt-3">
                                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                                        <span wire:loading.remove>Enregistrer les modifications</span>
                                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 2: BRANDING -->
                        <div class="tab-pane fade" id="appearance" role="tabpanel" wire:ignore.self>
                            <h5 class="mb-4 text-primary">Identité Visuelle</h5>
                            <form wire:submit.prevent="saveBranding">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Logo Principal</label>
                                        <div class="p-3 border rounded-4 bg-light text-center mb-2">
                                            @if($logo)
                                                <img src="{{ $logo->temporaryUrl() }}" style="max-height: 80px;">
                                            @elseif($existingLogo)
                                                <img src="{{ asset('storage/'.$existingLogo) }}" style="max-height: 80px;">
                                            @endif
                                        </div>
                                        <input type="file" wire:model="logo" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Favicon</label>
                                        <div class="p-3 border rounded-4 bg-light text-center mb-2">
                                            @if($favicon)
                                                <img src="{{ $favicon->temporaryUrl() }}" style="height: 32px; width:32px;">
                                            @elseif($existingFavicon)
                                                <img src="{{ asset('storage/'.$existingFavicon) }}" style="height: 32px; width:32px;">
                                            @endif
                                        </div>
                                        <input type="file" wire:model="favicon" class="form-control">
                                    </div>
                                </div>
                                <div class="mt-4 border-top pt-3">
                                    <button type="submit" class="btn btn-primary px-5">Mettre à jour les visuels</button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 3: INTEGRATIONS -->
                        <div class="tab-pane fade" id="integrations" role="tabpanel" wire:ignore.self>
                            <div class="row">
                                <div class="col-md-7">
                                    <h5 class="mb-4 text-primary">Configuration Serveur Email (SMTP)</h5>
                                    <form wire:submit.prevent="saveIntegrations">
                                        <div class="row g-3">
                                            <div class="col-md-9">
                                                <label class="form-label">Hôte SMTP</label>
                                                <input type="text" wire:model="smtp_host" class="form-control" placeholder="mail.cndd-benin.org">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Port</label>
                                                <input type="number" wire:model="smtp_port" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Utilisateur SMTP</label>
                                                <input type="text" wire:model="smtp_user" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Mot de passe SMTP</label>
                                                <input type="password" wire:model="smtp_pass" class="form-control">
                                            </div>
                                            <div class="col-12 mt-4">
                                                <h5 class="mb-3 text-primary border-top pt-3">Tracking & Social</h5>
                                                <label class="form-label">Google Analytics ID</label>
                                                <input type="text" wire:model="google_analytics_id" class="form-control" placeholder="G-XXXXXXXX">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Lien Facebook</label>
                                                <input type="text" wire:model="socials.fb" class="form-control form-control-sm">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Lien LinkedIn</label>
                                                <input type="text" wire:model="socials.ln" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-4 px-5">Sauvegarder les clés</button>
                                    </form>
                                </div>
                                <div class="col-md-5 border-start bg-light bg-opacity-50 p-4 rounded-4">
                                    <div class="alert alert-soft-warning border-0 small">
                                        <i class="fi fi-rr-info me-2"></i> Ces réglages affectent directement l'envoi de la newsletter et les formulaires de contact. Assurez-vous des informations fournies par votre hébergeur.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 4: BACKUP -->
                        <div class="tab-pane fade" id="backup" role="tabpanel" wire:ignore.self>
                            <h5 class="mb-4 text-primary">Gestion des Données & Sauvegardes</h5>
                            <div class="card border dashed p-4 text-center bg-light">
                                <i class="fi fi-rr-database fs-1 text-muted mb-3 d-block"></i>
                                <h6>Protection de vos données</h6>
                                <p class="text-muted small px-lg-5">Il est recommandé d'effectuer une sauvegarde complète avant chaque mise à jour majeure du système ou modification massive de la liste du personnel.</p>
                                <div class="d-flex justify-content-center gap-2 mt-3">
                                    <button wire:click="runBackup" class="btn btn-primary rounded-3 px-4 shadow-sm"><i class="fi fi-rr-download me-1"></i> Sauvegarder la Base de Données</button>
                                    <button class="btn btn-outline-secondary rounded-3"><i class="fi fi-rr-file-export me-1"></i> Exporter tout en CSV</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

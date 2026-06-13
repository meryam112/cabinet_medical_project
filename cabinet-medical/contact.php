<?php require_once 'includes/header.php'; ?>

<div class="container mt-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">📞 Contactez-nous</h2>
        <p class="text-muted">Nous sommes là pour vous aider</p>
    </div>

    <div class="row g-4">

        <!-- Infos contact -->
        <div class="col-md-5">

            <div class="card-service card-blue mb-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="me-3" style="font-size:2rem;">📍</div>
                    <div>
                        <h6 class="fw-bold mb-0">Adresse</h6>
                        <p class="text-muted mb-0">
                            12 Rue, Al houceima, Maroc
                        </p>
                    </div>
                </div>
            </div>

            <div class="card-service card-green mb-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="me-3" style="font-size:2rem;">📞</div>
                    <div>
                        <h6 class="fw-bold mb-0">Téléphone</h6>
                        <p class="text-muted mb-0">05 35 XX XX XX</p>
                    </div>
                </div>
            </div>

            <div class="card-service card-pink mb-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="me-3" style="font-size:2rem;">📧</div>
                    <div>
                        <h6 class="fw-bold mb-0">Email</h6>
                        <p class="text-muted mb-0">contact@alshifa.ma</p>
                    </div>
                </div>
            </div>

            <div class="card-service" 
                 style="background:#fff8e1; border: 2px solid #ffe082 !important;">
                <div class="d-flex align-items-center mb-2">
                    <div class="me-3" style="font-size:2rem;">🕐</div>
                    <div>
                        <h6 class="fw-bold mb-0">Horaires d'ouverture</h6>
                        <p class="text-muted mb-0">Lun - Ven : 8h - 20h</p>
                        <p class="text-muted mb-0">Samedi : 9h - 17h</p>
                        <p class="text-muted mb-0">Dimanche : Fermé</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Formulaire contact -->
        <div class="col-md-7">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">✉️ Envoyer un message</h5>

                <!-- Ce formulaire est juste visuel pour le projet -->
                <div class="alert alert-info">
                    💡 Remplissez ce formulaire et nous vous répondrons 
                    dans les plus brefs délais.
                </div>

                <form>
                    <div class="mb-3">
                        <label class="fw-bold">Nom complet</label>
                        <input type="text" 
                               class="form-control mt-1" 
                               placeholder="Votre nom">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Email</label>
                        <input type="email" 
                               class="form-control mt-1" 
                               placeholder="votre@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Sujet</label>
                        <select class="form-control mt-1">
                            <option>Demande de renseignements</option>
                            <option>Problème avec un rendez-vous</option>
                            <option>Autre</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Message</label>
                        <textarea class="form-control mt-1" 
                                  rows="4" 
                                  placeholder="Votre message..."></textarea>
                    </div>
                    <button type="button" 
                            class="btn btn-hero w-100"
                            onclick="alert('Message envoyé ! Nous vous répondrons bientôt.')">
                        📨 Envoyer le message
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
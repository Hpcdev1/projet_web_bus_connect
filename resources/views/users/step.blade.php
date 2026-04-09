@extends('users.app')

@section('content')

<div class="page-wrapper">

    <div class="dashboard-card p-6 fade-in">

        <h2 class="text-xl font-bold mb-6 text-slate-800">
            Réserver un trajet
        </h2>

        <!-- STEPPER -->
        <div id="stepper" class="w-full">

            <!-- STEPS -->
            <div class="flex items-center justify-between mb-10">

                <div class="step flex-1 text-center" data-step="1">
                    <div class="step-circle active">1</div>
                    <p class="step-label">Trajet</p>
                </div>

                <div class="step-line"></div>

                <div class="step flex-1 text-center" data-step="2">
                    <div class="step-circle">2</div>
                    <p class="step-label">Informations</p>
                </div>

                <div class="step-line"></div>

                <div class="step flex-1 text-center" data-step="3">
                    <div class="step-circle">3</div>
                    <p class="step-label">Confirmation</p>
                </div>

            </div>

            <!-- STEP 1 -->
            <div class="step-content" data-content="1">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text" placeholder="Ville de départ" class="input">
                    <input type="text" placeholder="Destination" class="input">
                    <input type="date" class="input">
                    <input type="number" placeholder="Nombre de places" class="input">

                </div>
            </div>

            <!-- STEP 2 -->
            <div class="step-content hidden" data-content="2">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text" placeholder="Nom" class="input">
                    <input type="text" placeholder="Prénom" class="input">
                    <input type="email" placeholder="Email" class="input">
                    <input type="text" placeholder="Téléphone" class="input">

                </div>
            </div>

            <!-- STEP 3 -->
            <div class="step-content hidden" data-content="3">
                <div class="text-center">

                    <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>

                    <h3 class="text-lg font-bold mb-2">
                        Vérification de votre réservation
                    </h3>

                    <p class="text-gray-500">
                        Cliquez sur "Confirmer" pour finaliser votre réservation.
                    </p>

                </div>
            </div>

            <!-- BUTTONS -->
            <div class="flex justify-between mt-8">

                <button id="prevBtn" class="btn-secondary">
                    Précédent
                </button>

                <button id="nextBtn" class="btn-primary">
                    Suivant
                </button>

            </div>

        </div>
    </div>
</div>

<!-- STYLE -->
<style>
.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    font-weight: bold;
    transition: 0.3s;
}

.step-circle.active {
    background: #3b82f6;
    color: white;
}

.step-circle.completed {
    background: #10b981;
    color: white;
}

.step-line {
    height: 3px;
    background: #e2e8f0;
    flex: 1;
}

.step-label {
    margin-top: 8px;
    font-size: 13px;
    color: #64748b;
}

.input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    outline: none;
}

.input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59,130,246,0.1);
}

.btn-primary {
    background: #3b82f6;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
}

.btn-secondary {
    background: #e2e8f0;
    padding: 10px 18px;
    border-radius: 8px;
}
</style>

<!-- SCRIPT -->
<script>
let currentStep = 1;

const steps = document.querySelectorAll('.step');
const contents = document.querySelectorAll('.step-content');

document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentStep < 3) {
        currentStep++;
        updateStepper();
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentStep > 1) {
        currentStep--;
        updateStepper();
    }
});

function updateStepper() {

    steps.forEach(step => {
        let stepNum = step.dataset.step;
        let circle = step.querySelector('.step-circle');

        circle.classList.remove('active', 'completed');

        if (stepNum == currentStep) {
            circle.classList.add('active');
        } else if (stepNum < currentStep) {
            circle.classList.add('completed');
        }
    });

    contents.forEach(content => {
        content.classList.add('hidden');
        if (content.dataset.content == currentStep) {
            content.classList.remove('hidden');
        }
    });
}
</script>

@endsection
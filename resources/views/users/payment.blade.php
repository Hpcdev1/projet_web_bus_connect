@extends('users.app')

@section('content')
<style>
    @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-content {
    animation: fadeIn 0.3s ease;
}

.option-card {
    transition: all 0.2s ease;
    border: 2px solid #e5e7eb;
}

.option-card:hover {
    border-color: #3b82f6;
}

.option-card.selected {
    border-color: #3b82f6;
    background-color: #eff6ff;
}

.step-indicator {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-weight: 600;
    margin-right: 8px;
}

.step-active {
    background-color: #3b82f6;
    color: white;
}

.step-completed {
    background-color: #10b981;
    color: white;
}

.step-inactive {
    background-color: #e5e7eb;
    color: #6b7280;
}

</style>
    <!-- Étapes de réservation -->
    <!-- STEPPER -->
<div class="flex justify-center mt-6 mb-6">
    <div class="flex items-center" id="stepper">

        <!-- Step 1 -->
        <div class="flex items-center step" data-step="1">
            <div class="step-indicator step-active">1</div>
            <div class="text-sm">
                <p class="font-medium text-blue-600">Trajet</p>
                <p class="text-blue-500">En cours</p>
            </div>
        </div>

        <div class="w-16 h-1 bg-gray-300 mx-4"></div>

        <!-- Step 2 -->
        <div class="flex items-center step" data-step="2">
            <div class="step-indicator step-inactive">2</div>
            <div class="text-sm">
                <p class="font-medium text-gray-500">Passagers</p>
                <p class="text-gray-400">Suivant</p>
            </div>
        </div>

        <div class="w-16 h-1 bg-gray-300 mx-4"></div>

        <!-- Step 3 -->
        <div class="flex items-center step" data-step="3">
            <div class="step-indicator step-inactive">3</div>
            <div class="text-sm">
                <p class="font-medium text-gray-500">Récapitulatif</p>
                <p class="text-gray-400">Suivant</p>
            </div>
        </div>

        <div class="w-16 h-1 bg-gray-300 mx-4"></div>

        <!-- Step 4 -->
        <div class="flex items-center step" data-step="4">
            <div class="step-indicator step-inactive">4</div>
            <div class="text-sm">
                <p class="font-medium text-gray-500">Paiement</p>
                <p class="text-gray-400">Final</p>
            </div>
        </div>

    </div>
</div>

<!-- CONTENU DES STEPS -->
<div class="max-w-xl mx-auto">

    <div class="step-content" data-step="1">
        <p class="mb-2 font-medium">Choisir un trajet</p>
        <select id="trajet" class="border p-2 w-full">
            <option value="">-- Choisir --</option>
            <option value="1">Cotonou → Porto-Novo</option>
        </select>
        <button class="next-btn mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Continuer
        </button>
    </div>

    <div class="step-content hidden" data-step="2">
        <p class="mb-2 font-medium">Nombre de passagers</p>
        <input type="number" id="passagers" min="1" class="border p-2 w-full">
        <button class="next-btn mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Continuer
        </button>
    </div>

    <div class="step-content hidden" data-step="3">
        <p class="mb-4 font-medium">Récapitulatif</p>
        <p class="text-sm text-gray-600">Résumé ici (modifiable)</p>
        <button class="next-btn mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Aller au paiement
        </button>
    </div>

    <div class="step-content hidden" data-step="4">
        <p class="font-medium">Paiement</p>
        <p class="text-sm text-gray-600">Zone paiement</p>
    </div>

</div>

<script>
let currentStep = 1;

function validateStep(step) {
    if (step === 1) {
        return document.getElementById('trajet').value !== '';
    }

    if (step === 2) {
        return document.getElementById('passagers').value > 0;
    }

    return true;
}

function updateUI(step) {
    // contenus
    document.querySelectorAll('.step-content').forEach(c => {
        c.classList.add('hidden');
        if (parseInt(c.dataset.step) === step) {
            c.classList.remove('hidden');
        }
    });

    // stepper
    document.querySelectorAll('.step').forEach(s => {
        const sStep = parseInt(s.dataset.step);
        const indicator = s.querySelector('.step-indicator');

        indicator.classList.remove('step-active', 'step-completed', 'step-inactive');

        if (sStep < step) {
            indicator.classList.add('step-completed');
            indicator.innerHTML = '✓';
        } else if (sStep === step) {
            indicator.classList.add('step-active');
            indicator.innerHTML = sStep;
        } else {
            indicator.classList.add('step-inactive');
            indicator.innerHTML = sStep;
        }
    });
}

document.querySelectorAll('.next-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        if (!validateStep(currentStep)) {
            alert('Veuillez valider cette étape avant de continuer');
            return;
        }
        currentStep++;
        updateUI(currentStep);
    });
});
</script>

@endsection
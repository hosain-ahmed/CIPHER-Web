const steps = document.querySelectorAll("#tourSteps article");
const backButton = document.getElementById("previousStep");
const nextButton = document.getElementById("nextStep");
let currentStep = 0;

function showStep() {
    for (let index = 0; index < steps.length; index++) {
        steps[index].hidden = index !== currentStep;
    }
    backButton.disabled = currentStep === 0;
    nextButton.hidden = currentStep === steps.length - 1;
    document.getElementById("startPractice").hidden = !nextButton.hidden;
}

backButton.addEventListener("click", function () {
    currentStep--;
    showStep();
});
nextButton.addEventListener("click", function () {
    currentStep++;
    showStep();
});
showStep();
document.getElementById("tourControls").hidden = false;

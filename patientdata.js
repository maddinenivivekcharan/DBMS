const patientCards = document.getElementById("patientCards");
const addPatientBtn = document.getElementById("addPatientBtn");
const patientModal = document.getElementById("patientModal");
const closeModal = document.getElementsByClassName("close")[0];
const patientForm = document.getElementById("patientForm");

addPatientBtn.onclick = function() {
    patientModal.style.display = "block";
};

closeModal.onclick = function() {
    patientModal.style.display = "none";
};

window.onclick = function(event) {
    if (event.target === patientModal) {
        patientModal.style.display = "none";
    }
};

patientForm.onsubmit = function(e) {
    e.preventDefault();

    const name = document.getElementById("name").value;
    const age = document.getElementById("age").value;
    const gender = document.getElementById("gender").value;
    const medications = document.getElementById("medications").value;

    const patientCard = document.createElement("div");
    patientCard.classList.add("patient-card");
    patientCard.innerHTML = `
        <h3>${name}</h3>
        <p>Age: ${age}</p>
        <p>Gender: ${gender}</p>
        <p>Medications: ${medications}</p>
    `;

    patientCards.appendChild(patientCard);

    patientModal.style.display = "none";
    patientForm.reset();
};

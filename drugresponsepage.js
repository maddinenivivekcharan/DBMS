document.getElementById('prediction-form').addEventListener('submit', function (event) {
    event.preventDefault();

    const markers = Array.from(document.getElementById('genetic-markers').selectedOptions).map(option => option.value);
    const drug = document.getElementById('drug-select').value;

    const response = predictDrugResponse(markers, drug);
    document.getElementById('response-text').textContent = response.text;

    const ctx = document.getElementById('response-chart').getContext('2d');
    const data = {
        labels: ['Efficacy', 'Adverse Effects'],
        datasets: [{
            label: 'Drug Response',
            data: response.data,
            backgroundColor: ['#4CAF50', '#FF5722'],
        }]
    };

    new Chart(ctx, {
        type: 'bar',
        data: data,
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    document.getElementById('prediction-result').classList.remove('hidden');
});

// Mock function to predict drug response based on genetic markers and selected drug
function predictDrugResponse(markers, drug) {
    // Simulating drug response based on markers and drug
    let efficacy = Math.floor(Math.random() * 100);
    let adverseEffects = 100 - efficacy;

    return {
        text: `Predicted efficacy for ${drug} based on selected markers: ${efficacy}%.`,
        data: [efficacy, adverseEffects]
    };
}

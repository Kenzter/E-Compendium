const mainContent = document.getElementById("main-content");
const allCalc = document.querySelectorAll('.calculator');

function showCalculator(id) {
    // Hide main content
    if (mainContent) mainContent.classList.add('hidden');
    
    // Hide all calculators
    allCalc.forEach(calc => calc.style.display = 'none');
    
    // Show the selected calculator
    const selectedCalc = document.getElementById(id);
    if (selectedCalc) selectedCalc.style.display = 'block';
}

window.onload = function () {
    setTimeout(() => {
        document.querySelector(".preloader").style.display = "none";
        document.querySelector(".content").style.display = "block";
    }, 100);
};

//INDUCTANCE
function calculateInductance() {
    let N = parseFloat(document.getElementById("turns").value);
    let mu = parseFloat(document.getElementById("permeability").value);
    let A = parseFloat(document.getElementById("area").value);
    let l = parseFloat(document.getElementById("length").value);
    document.getElementById("inductanceResult").innerText = ((N * N * mu * A) / l).toFixed(6);
}

//INDUCTIVE REACTANCE
function calculateInductiveReactance() {
    let f = parseFloat(document.getElementById("freq").value);
    let L = parseFloat(document.getElementById("inductance_ir").value);
    document.getElementById("xlResult").innerText = (2 * Math.PI * f * L).toFixed(2);
}

//CAPACITANCE
function calculateCapacitance() {
    let Q = parseFloat(document.getElementById("charge").value);
    let V = parseFloat(document.getElementById("voltage").value);
    document.getElementById("capacitanceResult").innerText = (Q / V).toExponential(2);
}

//CAPACITIVE REACTANCE
function calculateCapacitiveReactance() {
    let f = parseFloat(document.getElementById("freqC").value);
    let C = parseFloat(document.getElementById("capacitance").value);

    if (f > 0 && C > 0) {
        const xc = 1 / (2 * Math.PI * f * C);
        document.getElementById("xcResult").innerText = xc.toFixed(2);
    } else {
        document.getElementById("xcResult").innerText = "Invalid input";
    }
}

//OHM'S LAW - BALE 3 CALCULATOR IN 1 PAGE HIWA-HIWALAY ANG VOLTAGE, CURRENT, RESISTANCE
function calculateVoltage() {
    let I = parseFloat(document.getElementById("current").value);
    let R = parseFloat(document.getElementById("resistance").value);

    if (!isNaN(I) && !isNaN(R)) {
        const V = I * R;
        document.getElementById("voltageResult").innerText = V.toFixed(2);
    } else {
        document.getElementById("voltageResult").innerText = "Invalid input";
    }
}

function calculateCurrentO() {
    let V = parseFloat(document.getElementById("voltageInput").value);
    let R = parseFloat(document.getElementById("resistanceInput").value);

    if (!isNaN(V) && !isNaN(R) && R !== 0) {
        const I = V / R;
        document.getElementById("currentResult").innerText = I.toFixed(2);
    } else {
        document.getElementById("currentResult").innerText = "Invalid input";
    }
}

function calculateResistance() {
    let V = parseFloat(document.getElementById("voltageR").value);
    let I = parseFloat(document.getElementById("currentR").value);

    if (!isNaN(V) && !isNaN(I) && I !== 0) {
        const R = V / I;
        document.getElementById("resistanceResult").innerText = R.toFixed(2);
    } else {
        document.getElementById("resistanceResult").innerText = "Invalid input";
    }
}

//RESISTOR COLOR CODING
function calculateResistor() {
    const band1 = parseInt(document.getElementById("band1").value);
    const band2 = parseInt(document.getElementById("band2").value);
    const multiplier = parseFloat(document.getElementById("multiplier").value);
    const tolerance = document.getElementById("tolerance").value;

    const resistance = ((band1 * 10) + band2) * multiplier;

    let result = `${resistance.toLocaleString()} Ω ${tolerance}`;
    document.getElementById("resistorResult").innerText = result;
}

//POWER
function calculatePower() {
    let I = parseFloat(document.getElementById("current-p").value);
    let V = parseFloat(document.getElementById("voltage-p").value);

    if (!isNaN(I) && !isNaN(V)) {
        let answer = I * V;
        document.getElementById("powerResult").innerText = answer.toFixed(2);
    }
    else {
        document.getElementById("powerResult").innerText = "Invalid input";
    }
}

function calculateCurrent() {
    let P = parseFloat(document.getElementById("power-c").value);
    let V = parseFloat(document.getElementById("voltage-c").value);

    if (!isNaN(P) && !isNaN(V)  && V != 0) {
        let answer = P / V;
        document.getElementById("currentResult-p").innerText = answer.toFixed(2);
    }
    else if(V == 0){
        document.getElementById("currentResult-p").innerText = "Invalid input. Cannot divide by zero!";
    }
    else {
        document.getElementById("currentResult-p").innerText = "Invalid input";
    }
}

function calculateVolt() {
    let P = parseFloat(document.getElementById("power-v").value);
    let I = parseFloat(document.getElementById("current-v").value);

    if (!isNaN(P) && !isNaN(I)  && I != 0) {
        let answer = P / I;
        document.getElementById("voltResult-v").innerText = answer.toFixed(2);
    }
    else if(I == 0){
        document.getElementById("voltResult-v").innerText = "Invalid input. Cannot divide by zero!";
    }
    else {
        document.getElementById("voltResult-v").innerText = "Invalid input";
    }
}

//SERIES CAPACITOR
function generateCapInputs() {
    let num = parseInt(document.getElementById("numCaps").value);
    let container = document.getElementById("capacitorInputs");

    container.innerHTML = ""; // Clear previous inputs

    if (isNaN(num) || num <= 0) return;

    for (let i = 1; i <= num; i++) {
        let label = document.createElement("label");
        label.textContent = `Capacitor ${i} (μF):`;

        let input = document.createElement("input");
        input.type = "number";
        input.id = `cap-${i}`;
        input.placeholder = `Cap ${i}`;

        container.appendChild(label);
        container.appendChild(input);
        container.appendChild(document.createElement("br"));
    }
}

function calculateSeriesCapacitor() {
    let num = parseInt(document.getElementById("numCaps").value);
    let resultElement = document.getElementById("scResult");

    if (isNaN(num) || num <= 0) {
        resultElement.innerText = "Invalid number of capacitors.";
        return;
    }

    let reciprocalSum = 0;

    for (let i = 1; i <= num; i++) {
        let capValue = parseFloat(document.getElementById(`cap-${i}`).value);
        if (isNaN(capValue) || capValue <= 0) {
            resultElement.innerText = `Invalid value for capacitor ${i}.`;
            return;
        }
        reciprocalSum += 1 / capValue;
    }

    let equivalent = 1 / reciprocalSum;
    resultElement.innerText = equivalent.toFixed(2) + " μF";
}

//PARALLEL CAPACITOR
function generateParCapInputs() {
    let num = parseInt(document.getElementById("numParCaps").value);
    let container = document.getElementById("parcapacitorInputs");

    container.innerHTML = ""; // Clear previous inputs

    if (isNaN(num) || num <= 0) return;

    for (let i = 1; i <= num; i++) {
        let label = document.createElement("label");
        label.textContent = `Capacitor ${i} (μF):`;

        let input = document.createElement("input");
        input.type = "number";
        input.id = `cap-p-${i}`;
        input.placeholder = `Cap ${i}`;

        container.appendChild(label);
        container.appendChild(input);
        container.appendChild(document.createElement("br"));
    }
}

function calculateParCapacitor() {
    let num = parseInt(document.getElementById("numParCaps").value);
    let resultElement = document.getElementById("pcResult");

    if (isNaN(num) || num <= 0) {
        resultElement.innerText = "Invalid number of capacitors.";
        return;
    }

    let capSum = 0;

    for (let i = 1; i <= num; i++) {
        let parcapValue = parseFloat(document.getElementById(`cap-p-${i}`).value);
        if (isNaN(parcapValue) || parcapValue <= 0) {
            resultElement.innerText = `Invalid value for capacitor ${i}.`;
            return;
        }
        capSum += parcapValue;
    }

    let equivalent = capSum;
    console.log(equivalent);
    resultElement.innerText = equivalent.toFixed(2) + " μF";
}

//SERIES RESISTOR
function generateResInputs() {
    let num = parseInt(document.getElementById("numRes").value);
    let container = document.getElementById("resInputs");

    container.innerHTML = ""; // Clear previous inputs

    if (isNaN(num) || num <= 0) return;

    for (let i = 1; i <= num; i++) {
        let label = document.createElement("label");
        label.textContent = `Resistor ${i} (Ω):`;

        let input = document.createElement("input");
        input.type = "number";
        input.id = `res-s${i}`;
        input.placeholder = `Res ${i}`;

        container.appendChild(label);
        container.appendChild(input);
        container.appendChild(document.createElement("br"));
    }
}

function calculateSres() {
    let num = parseInt(document.getElementById("numRes").value);
    let resultElement = document.getElementById("srResult");

    if (isNaN(num) || num <= 0) {
        resultElement.innerText = "Invalid number of resistors.";
        return;
    }

    let resSum = 0;

    for (let i = 1; i <= num; i++) {
        let resValue = parseFloat(document.getElementById(`res-s${i}`).value);
        if (isNaN(resValue) || resValue <= 0) {
            resultElement.innerText = `Invalid value for resistor ${i}.`;
            return;
        }
        resSum += resValue;
    }

    let equivalent = resSum;
    console.log(equivalent);
    resultElement.innerText = equivalent.toFixed(2) + "Ω";
}

//PARALLEL RESISTOR
function generatePResInputs() {
    let num = parseInt(document.getElementById("numPRes").value);
    let container = document.getElementById("presInputs");

    container.innerHTML = ""; // Clear previous inputs

    if (isNaN(num) || num <= 0) return;

    for (let i = 1; i <= num; i++) {
        let label = document.createElement("label");
        label.textContent = `Resistor ${i} (Ω):`;

        let input = document.createElement("input");
        input.type = "number";
        input.id = `res-p${i}`;
        input.placeholder = `Res ${i}`;

        container.appendChild(label);
        container.appendChild(input);
        container.appendChild(document.createElement("br"));
    }
}

function calculatePres() {
    let num = parseInt(document.getElementById("numPRes").value);
    let resultElement = document.getElementById("prResult");

    if (isNaN(num) || num <= 0) {
        resultElement.innerText = "Invalid number of resistors.";
        return;
    }

    let reciprocalSum = 0;

    for (let i = 1; i <= num; i++) {
        let prValue = parseFloat(document.getElementById(`res-p${i}`).value);
        if (isNaN(prValue) || prValue <= 0) {
            resultElement.innerText = `Invalid value for resistor ${i}.`;
            return;
        }
        reciprocalSum += 1 / prValue;
    }

    let equivalent = 1 / reciprocalSum;
    resultElement.innerText = equivalent.toFixed(2) + "Ω";
}

console.log(window.innerWidth + "x" + window.innerHeight);

// Navbar toggle icon logic (shows "<" when open, ">" when collapsed)
window.addEventListener("DOMContentLoaded", () => {
    const toggleIcon = document.getElementById('navToggleIcon');
    const navbar = document.querySelector('.navbar');

    if (toggleIcon && navbar) {
        navbar.addEventListener('mouseenter', () => {
            toggleIcon.textContent = '<';
        });

        navbar.addEventListener('mouseleave', () => {
            toggleIcon.textContent = '>';
        });
    }
});

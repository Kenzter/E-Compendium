
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="calcstyles.css">
    <link rel="shortcut icon" href="calcimages/calculator-solid.svg" type="image/x-icon">
    <title>Calculator</title>
</head>
<body>
<div class="preloader">
    <div class="typing-dots">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>

<div class="content">
    <nav class="navbar">
        <ul class="navbar-nav">
                        <!-- Footer Logo -->
                        <li class="nav-footer">
                            <div class="footer-logo">E</div>
                        </li>
            <!-- Toggle Icon -->
            <li class="nav-toggle">
                <span id="navToggleIcon">&gt;</span>
            </li>
    
            <!-- Homepage (icon retained) -->
            <li class="nav-item">
                <a href="../index.php" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" height="40" width="40" viewBox="0 0 576 512">
                        <path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/>
                    </svg>
                    <span class="linktext">Homepage</span>
                </a>
            </li>
    
            <!-- Calculator Links (no icons) -->
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('inductance')"><span class="linktext">Inductance</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('ir')"><span class="linktext">Inductive Reactance</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('capacitance')"><span class="linktext">Capacitance</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('cr')"><span class="linktext">Capacitive Reactance</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('ol')"><span class="linktext">Ohm's Law</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('power')"><span class="linktext">Power</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('sc')"><span class="linktext">Series Capacitor</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('pc')"><span class="linktext">Parallel Capacitor</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('sr')"><span class="linktext">Series Resistor</span></a></li>
            <li class="nav-item"><a href="#" class="nav-link" onclick="showCalculator('pr')"><span class="linktext">Parallel Resistor</span></a></li>
    

        </ul>
    </nav>
    

    <div id="main-content" class="main">
        <h1>Welcome to E-Compendium's Calculator Section</h1>
        <p>Hover over the navigation bar and select a calculator to begin.</p>
    </div>

    <!-- All calculator sections -->
    <div id="inductance" class="calculator">
        <h2 style="text-align: center;">INDUCTANCE CALCULATOR</h2>

        <div class="inductance-calculator-container">
            <!-- Calculator A -->
            <div class="calc-box">
                <label for="permeability">Permeability:</label>
                <input type="number" id="permeability" placeholder="μ">
                <label for="numTurns">Number of Turns:</label>
                <input type="number" id="turns" placeholder="Number of Turns">
                <label for="area">Area:</label>
                <input type="number" id="area" placeholder="Area (m²)">
                <label for="length">Area:</label>
                <input type="number" id="length" placeholder="Length (m)">
                <button onclick="calculateInductance()">Calculate</button>
            </div>
            <div class="answer-box">Result: <span id="inductanceResult"></span></div>
            <div class="image-box">
                <img src="calcimages/inductance.jpg" alt="Formula">
            </div>
        </div>
        <div class="inductance-guidelines">
            <h3>INDUCTANCE CALCULATOR GUIDELINES</h3>
            <p>Remember to click 'Calculate' button to see result of calculation.</p>
            <p>This Inductance calculator is in three parts. Just use the appropriate part of the calculator using the following guideline:</p>
        </div>
    </div>

    <div id="ir" class="calculator">
        <h2 style="text-align: center;">INDUCTIVE REACTANCE CALCULATOR</h2>
    
        <div class="inductive-reactance-calculator-container">
            <!-- Calculator Input Box -->
            <div class="calc-box">
                <label for="freq">Frequency (Hz):</label>
                <input type="number" id="freq" placeholder="Frequency in Hz">
                
                <label for="inductance_ir">Inductance (H):</label>
                <input type="number" id="inductance_ir" placeholder="Inductance in H">
                
                <button onclick="calculateInductiveReactance()">Calculate</button>
            </div>
    
            <div class="answer-box">Result: <span id="xlResult"></span> Ω</div>
    
            <div class="image-box">
                <img src="calcimages/inductiveR.png" alt="Formula for Inductive Reactance">
            </div>
        </div>
    
        <!-- Guidelines -->
        <div class="inductive-reactance-guidelines">
            <h3>INDUCTIVE REACTANCE CALCULATOR GUIDELINES</h3>
            <p>Click the 'Calculate' button to find the Inductive Reactance (X<sub>L</sub>).</p>
            <p>Formula used: <strong>X<sub>L</sub> = 2πfL</strong>, where:</p>
            <ul>
                <li><strong>f</strong> = frequency in Hertz (Hz)</li>
                <li><strong>L</strong> = inductance in Henrys (H)</li>
                <li><strong>X<sub>L</sub></strong> = inductive reactance in Ohms (Ω)</li>
            </ul>
        </div>
    </div>

    <div id="capacitance" class="calculator">
        <h2 style="text-align: center;">CAPACITANCE CALCULATOR</h2>
    
        <div class="capacitance-calculator-container">
            <!-- Calculator Input Box -->
            <div class="calc-box">
                <label for="charge">Charge (Q):</label>
                <input type="number" id="charge" placeholder="Charge in Coulombs">
                
                <label for="voltage">Voltage (V):</label>
                <input type="number" id="voltage" placeholder="Voltage in Volts">
                
                <button onclick="calculateCapacitance()">Calculate</button>
            </div>
    
            <div class="answer-box">Result: <span id="capacitanceResult"></span> F</div>
    
            <div class="image-box">
                <img src="calcimages/capacitance.png" alt="Formula for Capacitance (C = Q/V)">
            </div>
        </div>
    
        <!-- Guidelines -->
        <div class="capacitance-guidelines">
            <h3>CAPACITANCE CALCULATOR GUIDELINES</h3>
            <p>Click the 'Calculate' button to find the Capacitance (C).</p>
            <p>Formula used: <strong>C = Q/V</strong>, where:</p>
            <ul>
                <li><strong>Q</strong> = charge in Coulombs (C)</li>
                <li><strong>V</strong> = voltage in Volts (V)</li>
                <li><strong>C</strong> = capacitance in Farads (F)</li>
            </ul>
        </div>
    </div>

    <div id="cr" class="calculator">
        <h2 style="text-align: center;">CAPACITIVE REACTANCE CALCULATOR</h2>
    
        <div class="capacitive-reactance-calculator-container">
            <!-- Calculator Input Box -->
            <div class="calc-box">
                <label for="freqC">Frequency (Hz):</label>
                <input type="number" id="freqC" placeholder="Frequency in Hz">
                
                <label for="capacitance">Capacitance (F):</label>
                <input type="number" id="capacitance" placeholder="Capacitance in Farads">
                
                <button onclick="calculateCapacitiveReactance()">Calculate</button>
            </div>
    
            <div class="answer-box">Result: <span id="xcResult"></span> Ω</div>
    
            <div class="image-box">
                <img src="calcimages/capacitive-reactance.png" alt="Formula: Xc = 1/(2πfC)">
            </div>
        </div>
    
        <!-- Guidelines -->
        <div class="capacitive-reactance-guidelines">
            <h3>CAPACITIVE REACTANCE CALCULATOR GUIDELINES</h3>
            <p>Click the 'Calculate' button to find the Capacitive Reactance (X<sub>C</sub>).</p>
            <p>Formula used: <strong>X<sub>C</sub> = 1/(2πfC)</strong>, where:</p>
            <ul>
                <li><strong>f</strong> = frequency in Hertz (Hz)</li>
                <li><strong>C</strong> = capacitance in Farads (F)</li>
                <li><strong>X<sub>C</sub></strong> = capacitive reactance in Ohms (Ω)</li>
            </ul>
        </div>
    </div>

    <div id="ol" class="calculator">
        <h2 style="text-align: center;">OHM'S LAW CALCULATOR</h2>
    
        <div class="ohms-law-calculator-container">
            <!-- Voltage Calculator -->
            <div class="calc-box">
                <h3>Calculate Voltage (V)</h3>
                <label for="current">Current (I):</label>
                <input type="number" id="current" placeholder="Current in Amps">
                
                <label for="resistance">Resistance (R):</label>
                <input type="number" id="resistance" placeholder="Resistance in Ohms">
                
                <button onclick="calculateVoltage()">Calculate V</button>
                <div class="ohmsAnswerbox">Voltage: <span id="voltageResult"></span> V</div>
            </div>
    
            <!-- Current Calculator -->
            <div class="calc-box">
                <h3>Calculate Current (I)</h3>
                <label for="voltageInput">Voltage (V):</label>
                <input type="number" id="voltageInput" placeholder="Voltage in Volts">
                
                <label for="resistanceInput">Resistance (R):</label>
                <input type="number" id="resistanceInput" placeholder="Resistance in Ohms">
                
                <button onclick="calculateCurrentO()">Calculate I</button>
                <div class="ohmsAnswerbox">Current: <span id="currentResult"></span> A</div>
            </div>
    
            <!-- Resistance Calculator -->
            <div class="calc-box">
                <h3>Calculate Resistance (R)</h3>
                <label for="voltageR">Voltage (V):</label>
                <input type="number" id="voltageR" placeholder="Voltage in Volts">
                
                <label for="currentR">Current (I):</label>
                <input type="number" id="currentR" placeholder="Current in Amps">
                
                <button onclick="calculateResistance()">Calculate R</button>
                <div class="ohmsAnswerbox">Resistance: <span id="resistanceResult"></span> Ω</div>
            </div>
    
            <div class="image-box">
                <img src="calcimages/ohms-law.png" alt="Ohm's Law Triangle (V=IR)">
            </div>
        </div>
    
        <!-- Guidelines -->
        <div class="ohms-law-guidelines">
            <h3>OHM'S LAW CALCULATOR GUIDELINES</h3>
            <p>Three calculators in one! Use any section to calculate the missing value.</p>
            <p>Formulas used:</p>
            <ul>
                <li><strong>V = I × R</strong> (Voltage = Current × Resistance)</li>
                <li><strong>I = V ÷ R</strong> (Current = Voltage ÷ Resistance)</li>
                <li><strong>R = V ÷ I</strong> (Resistance = Voltage ÷ Current)</li>
            </ul>
            <p>Note: Resistance cannot be zero when calculating current.</p>
        </div>
    </div>

    <div id="power" class="calculator">
        <h2 style="text-align: center;">POWER CALCULATOR</h2>
        <div class="power-law-calculator-container">
            <!-- Power Calculator -->
            <div class="calc-box">
                <h3>Calculate Power (W)</h3>
                <label for="current-p">Current (I):</label>
                <input type="number" id="current-p" placeholder="Current in Amps">
                
                <label for="voltage-p">Voltage (V):</label>
                <input type="number" id="voltage-p" placeholder="Voltage (V)">
                
                <button onclick="calculatePower()">Calculate P</button>
                <div class="powerAnswerbox">Power: <span id="powerResult"></span> W</div>
            </div>

            <!-- Current Calculator -->
            <div class="calc-box">
                <h3>Calculate Current (I)</h3>
                <label for="power-c">Power (W):</label>
                <input type="number" id="power-c" placeholder="Power in Watts">
                
                <label for="voltage-c">Voltage (V):</label>
                <input type="number" id="voltage-c" placeholder="Voltage (V)">
                
                <button onclick="calculateCurrent()">Calculate I</button>
                <div class="currentAnswerbox">Current: <span id="currentResult-p"></span> A</div>
            </div>

            <!-- Voltage Calculator -->
            <div class="calc-box">
                <h3>Calculate Voltage (V)</h3>
                <label for="power-v">Power (W):</label>
                <input type="number" id="power-v" placeholder="Power in Watts">
                
                <label for="current-v">Current (I):</label>
                <input type="number" id="current-v" placeholder="Current (I)">
                
                <button onclick="calculateVolt()">Calculate V</button>
                <div class="voltageAnswerbox">Current: <span id="voltResult-v"></span> V</div>
            </div>
            
            <div class="image-box-power">
                <img src="calcimages/power.jpg" alt="Formula">
            </div>
        </div>
        <div class="power-guidelines">
            <h3>OHM'S LAW CALCULATOR GUIDELINES</h3>
            <p>Three calculators in one! Use any section to calculate the missing value.</p>
            <p>Formulas used:</p>
            <ul>
                <li><strong>P = I × V</strong> (Power = Current × Voltage)</li>
                <li><strong>I = P ÷ V</strong> (Current = Power ÷ Voltage)</li>
                <li><strong>V = P ÷ I</strong> (Resistance = Power ÷ Current)</li>
            </ul>
            <p>Note: When doing Current or Voltage computations, Voltage (V) or Current (I) cannot be zero</p>
        </div>
    </div>

    <div id="sc" class="calculator">
        <h2 style="text-align: center;">SERIES CAPACITOR CALCULATOR</h2>
        <div class="sc-calculator-container">
            <div class="calc-box">
                <label for="numCaps">Number of Capacitors:</label>
                <input type="number" id="numCaps" placeholder="e.g. 3" oninput="generateCapInputs()">

                <div id="capacitorInputs"></div>

                <button onclick="calculateSeriesCapacitor()">Calculate</button>
                <div class="scAnswerbox">Answer: <span id="scResult"></span></div>
            </div>
            <div class="image-box-sc">
                <img src="calcimages/sc.png" alt="Formula">
            </div>
        </div>
        <div class="sc-guidelines">
            <h2 class="h2">SERIES CAPACITOR CALCULATOR GUIDELINES</h2>
            <h3>GENERAL INSTRUCTIONS</h3>
            <p>Enter the number of capacitors you're calculating for.</p>
            <p>Enter each capacitor's value in microfarads (μF).</p>
            <p>Make sure all values are positive numbers (no zero or negative values).</p>
            <h3>SERIES CAPACITOR GUIDELINES</h2>
            <p>Capacitors in series are connected end-to-end.</p>
            <p>The formula used is:</p>
            <p>1/Ceq = 1/C1 + 1/C2 + ... 1/CN</p>
            <p>The equivalent capacitance is always less than the smallest individual capacitor.</p>
        </div>
    </div>

    <div id="pc" class="calculator">
        <h2 style="text-align: center;">PARALLEL CAPACITOR CALCULATOR</h2>
        <div class="pc-calculator-container">
            <div class="calc-box">
                <label for="numParCaps">Number of Capacitors:</label>
                <input type="number" id="numParCaps" placeholder="e.g. 3" oninput="generateParCapInputs()">

                <div id="parcapacitorInputs"></div>

                <button onclick="calculateParCapacitor()">Calculate</button>
                <div class="pcAnswerbox">Answer: <span id="pcResult"></span></div>
            </div>

            <div class="image-box-pc">
                <img src="calcimages/pc.png" alt="Formula">
            </div>
        </div>
        <div class="pc-guidelines">
        <h2 class="h2">PARALLEL CAPACITOR CALCULATOR GUIDELINES</h3>
            <h3>GENERAL INSTRUCTIONS</h2>
            <p>Enter the number of capacitors you're calculating for.</p>
            <p>Enter each capacitor's value in microfarads (μF).</p>
            <p>Make sure all values are positive numbers (no zero or negative values).</p>
            <h3>PARALLEL CAPACITOR GUIDELINES</h2>
            <p>Capacitors in parallel are connected side by side, sharing the same two nodes.</p>
            <p>The formula used is:</p>
            <p>Ceq = C1 + C2 + ... Cn</p>
            <p>The equivalent capacitance is the sum of all capacitors.</p>
        </div>
    </div>

    <div id="sr" class="calculator">
        <h2 style="text-align: center;">SERIES RESISTOR CALCULATOR</h2>
        <div class="sr-calculator-container">
            <div class="calc-box">
                <label for="numRes">Number of Resistors:</label>
                <input type="number" id="numRes" placeholder="e.g. 3" oninput="generateResInputs()">

                <div id="resInputs"></div>

                <button onclick="calculateSres()">Calculate</button>
                <div class="srAnswerbox">Answer: <span id="srResult"></span></div>
            </div>

            <div class="image-box-sr">
                <img src="calcimages/sr.png" alt="Formula">
            </div>
        </div>
        <div class="sr-guidelines">
        <h2 class="h2">SERIES RESISTOR CALCULATOR GUIDELINES</h3>
            <h3>GENERAL INSTRUCTIONS</h2>
            <p>Enter the number of resistors you're calculating for.</p>
            <p>Enter each resistor's value in ohms (Ω).</p>
            <p>Make sure all values are positive numbers (no zero or negative values).</p>
            <h3>SERIES RESISTOR GUIDELINES</h2>
            <p>Resistors in parallel are connected side by side, sharing the same two nodes.</p>
            <p>The formula used is:</p>
            <p>Req = R1 + R2 + ... Rn</p>
            <p>The equivalent resistance is the sum of all resistors.</p>
        </div>
    </div>

    <div id="pr" class="calculator">
        <h2 style="text-align: center;">PARALLEL RESISTOR CALCULATOR</h2>
        <div class="pr-calculator-container">
            <div class="calc-box">
                <label for="numPRes">Number of Resistors:</label>
                <input type="number" id="numPRes" min="1" max="20" placeholder="e.g. 3" oninput="generatePResInputs()">

                <div id="presInputs"></div>

                <button onclick="calculatePres()">Calculate</button>
                <div class="prAnswerbox">Answer: <span id="prResult"></span></div>
            </div>

            <div class="image-box-pr">
                <img src="calcimages/pr.webp" alt="Formula">
            </div>
        </div>
        <div class="pr-guidelines">
        <h2 class="h2">PARALLEL RESISTOR CALCULATOR GUIDELINES</h3>
            <h3>GENERAL INSTRUCTIONS</h2>
            <p>Enter the number of resistors you're calculating for.</p>
            <p>Enter each resistor's value in ohms (Ω).</p>
            <p>Make sure all values are positive numbers (no zero or negative values).</p>
            <h3>PARALLEL RESISTOR GUIDELINES</h2>
            <p>Resistors in parallel are connected side by side, sharing the same two nodes.</p>
            <p>The formula used is:</p>
            <p>Req = 1/R1 + 1/R2 + ... 1/Rn</p>
            <p>The equivalent resistance is always less than the smallest individual resistor.</p>
        </div>
    </div>
</div>

<script src="calc.js"></script>
</body>
</html>

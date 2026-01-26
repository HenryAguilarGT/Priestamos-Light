<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Precalificación de Crédito - Sistema de Préstamos</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #1f2937;
        }
        
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.25rem 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            z-index: 50;
        }
        
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 6px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.5);
        }
        
        .hero {
            padding: 8rem 2rem 4rem;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hero-content {
            max-width: 600px;
            text-align: center;
            color: white;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.1;
        }
        
        .hero p {
            font-size: 1.25rem;
            opacity: 0.95;
            margin-bottom: 3rem;
            line-height: 1.6;
        }
        
        .lead-form {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            margin: 0 auto;
        }
        
        .form-title {
            color: #1f2937;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .form-subtitle {
            color: #6b7280;
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .form-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        /* Semáforo de calificación */
        .traffic-light {
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 2rem;
        }
        
        .traffic-light.active {
            display: flex;
        }
        
        .light-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            background: #1f2937;
            padding: 2rem 1.5rem;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .light {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #374151;
            box-shadow: inset 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: all 0.5s;
        }
        
        .light.active.red {
            background: #ef4444;
            box-shadow: 0 0 30px #ef4444, inset 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .light.active.yellow {
            background: #f59e0b;
            box-shadow: 0 0 30px #f59e0b, inset 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .light.active.green {
            background: #10b981;
            box-shadow: 0 0 30px #10b981, inset 0 4px 8px rgba(0, 0, 0, 0.3);
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .checking-text {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin-top: 1rem;
        }
        
        /* Resultado */
        .result {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        
        .result.active {
            display: block;
            animation: fadeIn 0.5s;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
            animation: scaleIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .result h2 {
            color: #10b981;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        
        .result p {
            color: #6b7280;
            font-size: 1.125rem;
            margin-bottom: 2rem;
        }
        
        .hidden {
            display: none;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .lead-form {
                padding: 2rem;
            }
            
            .light {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="logo">
                @php $c = \App\Models\Company::first(); @endphp
                @if($c && $c->logo_path)
                    <img src="{{ asset('storage/' . $c->logo_path) }}" alt="{{ $c->name }}" style="max-height: 40px; vertical-align: middle;">
                @else
                    💰 {{ $c->name ?? 'Préstamos' }}
                @endif
            </div>
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Staff Login</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section with Lead Capturer -->
    <section class="hero">
        <div class="hero-content">
            <h1>¿Necesitas un Préstamo?</h1>
            <p>Verifica tu precalificación en segundos. Rápido, fácil y sin compromiso.</p>
            
            <div class="lead-form">
                <!-- Formulario Inicial -->
                <div id="form-step">
                    <h3 class="form-title">Verificar Precalificación</h3>
                    <p class="form-subtitle">Completa estos datos para verificar tu elegibilidad</p>
                    
                    <form id="prequalifyForm">
                        <div class="form-group">
                            <label class="form-label">Últimos 4 dígitos de tu DPI/CUI</label>
                            <input type="text" 
                                   id="idDigits" 
                                   class="form-input" 
                                   placeholder="1234" 
                                   maxlength="4"
                                   pattern="[0-9]{4}"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Número de Teléfono</label>
                            <input type="tel" 
                                   id="phone" 
                                   class="form-input" 
                                   placeholder="1234-5678"
                                   required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.125rem;">
                            Verificar Ahora 🚀
                        </button>
                    </form>
                </div>
                
                <!-- Semáforo de Verificación -->
                <div id="checking-step" class="traffic-light">
                    <div class="light-container">
                        <div class="light red" id="redLight"></div>
                        <div class="light yellow" id="yellowLight"></div>
                        <div class="light green" id="greenLight"></div>
                    </div>
                    <p class="checking-text">Verificando tu información...</p>
                </div>
                
                <!-- Resultado Positivo -->
                <div id="result-step" class="result">
                    <div class="success-icon">✓</div>
                    <h2>¡Felicidades! 🎉</h2>
                    <p><strong>¡Has precalificado para un crédito!</strong></p>
                    <p>Nuestro equipo se pondrá en contacto contigo pronto para completar tu solicitud.</p>
                    <button onclick="resetForm()" class="btn btn-primary">Nueva Consulta</button>
                </div>
            </div>
        </div>
    </section>

    <script>
        const form = document.getElementById('prequalifyForm');
        const formStep = document.getElementById('form-step');
        const checkingStep = document.getElementById('checking-step');
        const resultStep = document.getElementById('result-step');
        const redLight = document.getElementById('redLight');
        const yellowLight = document.getElementById('yellowLight');
        const greenLight = document.getElementById('greenLight');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const idDigits = document.getElementById('idDigits').value;
            const phone = document.getElementById('phone').value;
            
            // Validación básica
            if (idDigits.length !== 4 || !phone) {
                alert('Por favor completa todos los campos correctamente');
                return;
            }
            
            // Ocultar formulario y mostrar semáforo
            formStep.classList.add('hidden');
            checkingStep.classList.add('active');
            
            // Animación del semáforo
            setTimeout(() => {
                redLight.classList.add('active');
            }, 500);
            
            setTimeout(() => {
                redLight.classList.remove('active');
                yellowLight.classList.add('active');
            }, 1500);
            
            setTimeout(() => {
                yellowLight.classList.remove('active');
                greenLight.classList.add('active');
            }, 2500);
            
            // Guardar el lead (opcional - puedes enviarlo al backend)
            setTimeout(async () => {
                try {
                    await fetch('/api/leads', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id_digits: idDigits,
                            phone: phone
                        })
                    });
                } catch (error) {
                    console.log('Lead saved locally');
                }
                
                // Mostrar resultado
                checkingStep.classList.remove('active');
                resultStep.classList.add('active');
            }, 3500);
        });

        function resetForm() {
            formStep.classList.remove('hidden');
            checkingStep.classList.remove('active');
            resultStep.classList.remove('active');
            redLight.classList.remove('active');
            yellowLight.classList.remove('active');
            greenLight.classList.remove('active');
            form.reset();
        }
    </script>
</body>
</html>

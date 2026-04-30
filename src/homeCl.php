<?php
session_start();

// Verificar si el formulario se ha enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener el nombre de usuario y la contraseña del formulario
    $name = $_POST['name'];
    $password = $_POST['password'];

    //  conexión a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'healthyhubb');
   
    // Verificar la conexión
    if ($conn->connect_error) {
        die("Error connecting to the database: " . $conn->connect_error);
    }

    // Consulta SQL para obtener información del usuario
    $sql = "SELECT id, role, hashed_password FROM users WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->store_result();

    // Verificar si se encontró un usuario con el id proporcionado
    if ($stmt->num_rows > 0)
     {
        // Enlazar los resultados de la consulta a variables
        $stmt->bind_result($user_id, $role, $hashed_password);
        $stmt->fetch();

        // Verificar la contraseña
        if (password_verify($password, $hashed_password)) {
           
            // Credenciales correctas, almacenar información en la sesión
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role;

            // Consulta SQL para obtener información adicional del usuario
            $sql_user_info = "SELECT * FROM user_information WHERE user_id = ?";
            $stmt_user_info = $conn->prepare($sql_user_info);
            $stmt_user_info->bind_param("i", $user_id);
            $stmt_user_info->execute();
            $result_user_info = $stmt_user_info->get_result();

            if ($result_user_info->num_rows > 0) {
                $row_user_info = $result_user_info->fetch_assoc();

                // Almacena más información según sea necesario en la sesión
                $_SESSION['name'] = $row_user_info['name'];
                $_SESSION['last_name'] = $row_user_info['last_name'];

            }

            // Redirigir a la página de inicio después de un inicio de sesión exitosol.php");
            exit();
        } 
    } 
    // Cerrar la conexión y liberar recursos
    $stmt->close();
    $stmt_user_info->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="css/swiper.min.css">
    <link rel="stylesheet" href="css\home_style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="//code.tidio.co/19gjx1piagv2r7vwgdvophpkdcjsn9tz.js" async></script>
</head>
<body>
    <header class="header">
        <div class="paste-button">
            <button class="button">Menu &nbsp; ▼</button>
            <div class="dropdown-content">
                <a class="smooth-scroll" href="#recipes">Recipes</a>
                <a class="smooth-scroll" href="#PR">Products recomendations</a>
                <a class="smooth-scroll" href="#blog">Healty Hubb Blog</a>
                <a class="smooth-scroll" href="#FQ">Frequently asked questions</a>
                <a class="smooth-scroll" href="#cu">Contact Us</a>
            </div>
        </div>
        <script>
            document.querySelectorAll('.smooth-scroll').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
        
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        </script>
        <div class="logo">
            <img src="img\logoH.png">
        </div>

        <div class="perfil">
            <a href="logout.php">
                <img class="cerrarSesion" src="img\cerrarSesion.png">    
            </a>
            <a href="profile_user.php">
                <img src="img\user.png">
            </a>
        </div>
    </header>

    <h2 class="bienvenida">Welcome <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?> to Healthy Hubb!</h2>

    <!--Primera parte-->
    <div id="recipes" class="recipes">
        <h1>Recipes</h1>
    </div>
    <div class="CreateR">
        <img src="img\mas.png">
        <a href="Recipes2.php" class="titleCR">
            CREATE RECIPES
        </a>
    </div>
    

<section class="sw">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Quinoa and Roasted Vegetable Salad </h1>
                        <img src="img\Salad1.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe1.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Grilled Salmon with Avocado Sauce</h1>
                        <img src="img\Salad3.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe3.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Chickpea and Cucumber Salad</h1>
                        <img src="img\Salad4.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe4.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Chicken Tacos with Yogurt Sauce</h1>
                        <img src="img\Salad5.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe5.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Fruit and Spinach Smoothie</h1>
                        <img src="img\Salad6.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe6.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Zucchini and Pesto Chicken Roll-Ups</h1>
                        <img src="img\Salad7.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe7.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Lentil Soup </h1>
                        <img src="img\Salad2.jpg">
                    </div>
                    <div class="details">
                        <a href="recipe2.html">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>

            </div>
    </section>

    <!--Segunda parte-->
    <section class="secondPart">
        <div id="PR" class="PR">
            <h1>Products recomendations</h1>
        </div>
    </section>
    <section class="sw">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Gold Standard 100% </h1>
                        <img src="img\pU.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/gold-standard-100-whey-proteina-de-suero-de-leche-optimum-nutrition-chocolate-5-libras.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Elite 100%</h1>
                        <img src="img\pD.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/elite-100-whey-proteina-de-suero-de-leche-dymatize-chocolate-5-libras.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Collagen Enhance Collagen and Hyaluronic Acid</h1>
                        <img src="img\pC.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/collagen-enhance-colageno-y-acido-hialuronico-resvitale-180-capsulas.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Women's Ultra Mega Active Vitamins and Minerals Women's</h1>
                        <img src="img\productoUno.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/women-s-ultra-mega-active-vitaminas-y-minerales-women-s-90-tabletas.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Triple Strength Fish Oil GNC 120</h1>
                        <img src="img\pro.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/triple-strength-fish-oil-aceite-de-pescado-omega-3-gnc-120-capsulas.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">Mega Men Vitamins and Minerals Men's</h1>
                        <img src="img\mega.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/mega-men-vitaminas-y-minerales-men-s-100-tabletas.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="imgBx">
                        <h1 class="nombre">BCAA Blue Raspberry Phantom Amino Acids</h1>
                        <img src="img\color.png">
                    </div>
                    <div class="details">
                        <a href="https://gnc.com.mx/bcaa-aminoacidos-ghost-blue-raspberry-404-grs.html" target="_blank">
                            <button class="button type1">
                                <span class="btn-txt">See</span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
    </section>
    <script type="text/javascript" src="js\swiper.min.js"></script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            initialSlide: 1,
            loop: true,
            loopedSlides: 7,
            effect: 'coverflow',
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 'auto',
            coverflowEffect: {
                rotate: 0,
                stretch: 0,
                depth: 100,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: '.swiper-pagination',
            },
        });
    </script>
    
            <section id="blog" class="blog">
                <h1>HEALTHY HUBB BLOG</h1>
                <section class="blog_texto">
                    <h2>Fabian Morales Trevizo. Age: 24</h2>
                    <p>"Healthy Hubb has revolutionized my practice! The ease of creating personalized meal plans and tracking progress has greatly improved client outcomes. Highly recommend for nutritionists looking to enhance their services"
                    </p>
                    <h2>Edan Romero Rosas. Age:43</h2>
                    <p>"I've been using Healthy Hubb for a year now, and I can't imagine my practice without it. The platform's comprehensive database and intuitive interface make managing clients' diets a breeze. It's a game-changer!"
                    </p>
                    <h2>Joshua Baker Pineda. Age:31</h2>
                    <p> "Healthy Hubb has exceeded my expectations. The ability to collaborate with clients in real-time, set goals, and monitor their progress has significantly improved client engagement and satisfaction. It's a must-have tool for any nutritionist."
                    </p>
                    <h2>Frigo Medici Romanov. Age:29</h2>
                    <p> "I've tried several nutrition software, but none compare to Healthy Hubb. The platform's user-friendly interface and robust features make it easy to streamline my practice and provide top-notch care to my clients. Highly recommended!"</p>
                </section>
            </section>
            <!--BOTON-->
            <div class="buttons">
                <a>
                    <button>Send us your experience :></button>
                </a>
            </div>
            <section id="FQ" class="FQ">
                <div class="FQ_A">
                    <h1>FRECUENTLY ASKED QUESTIONS</h1>
                </div>
                <div class="contenedor">
                    <div class="caja">
                        <h2> How does online nutrition consultation work on your platform?</h2>
                        <p>Our platform offers a convenient and secure way to connect with qualified nutritionists. You
                            can start by creating an account, browsing through our nutritionist profiles, and selecting
                            a professional who fits your needs. Once you've chosen a nutritionist, you can schedule an
                            appointment, and your consultation will take place through our private chat system. It's
                            that easy!</p>
                    </div>
                    <div class="caja">
                        <h2>Is my personal information and data safe on your platform?</h2>
                        <p>Yes, your privacy and data security are our top priorities. We employ industry-standard
                            encryption and security measures to protect your information. We also comply with all
                            relevant data protection regulations to ensure your peace of mind.</p>
                    </div>
                    <div class="caja">
                        <h2>What qualifications do your nutritionists have?</h2>
                        <p>Our platform offers a convenient and secure way to connect with qualified nutritionists. You
                            can start by creating an account, browsing through our nutritionist profiles, and selecting
                            a professional who fits your needs. Once you've chosen a nutritionist, you can schedule an
                            appointment, and your consultation will take place through our private chat system. It's
                            that easy!
                        </p>
                    </div>
                    <div class="caja">
                        <h2>What types of nutrition services do you offer?</h2>
                        <p>Our nutritionists offer a wide range of services, including
                            but not limited to:</p>
                        <ol class="lista">
                            <li>Personalized dietary guidance</li>
                            <li> Weight management</li>
                            <li>Meal planning</li>
                            <li> Specialized diets (e.g., vegan, gluten-free)</li>
                            <li>Nutritional support for medical conditions</li>
                        </ol>
                    </div>
                </div>
            </section>
            <section id="cu" class="contenedor_u">
                <div class="tema">
                    <h2>CONTACT US</h2>
                    <p>Have questions or need assistance? Feel free to reach out to us at</p>
                </div>
                <ul>
                    <a href="https://www.facebook.com/profile.php?id=61552478705219&mibextid=LQQJ4d" target="_blank">
                        <li style="--1:#a955ff;--j:#ea51ff;">
                            <span class="icon"><i class="fa fa-facebook"></i></span>
                            <span class="titulo">Facebook</span>
                            <link href="www.facebook.com">
                        </li>
                    </a>
                    <a href="https://instagram.com/_healthy_hubb_?utm_source=qr/" target="_blank">
                        <li style="--1:#FFA9C6;--j:#F434E2;">
                            <span class="icon"><i class="fa fa-instagram"></i></span>
                            <span class="titulo">Instagram</span>
                        </li>
                    </a>
                    <a href="mailto:healthyhubb.official@gmail.com" target="_blank">
                        <li style="--1:#ff0000;--j:rgb(246, 202, 202);">
                            <span class="icon"><i class="fa fa-envelope-o"></i></span>
                            <span class="titulo">Email</span>
                            <link href="www.facebook.com">
                        </li>
                    </a>
                </ul>
            </section>
</body>
</html>
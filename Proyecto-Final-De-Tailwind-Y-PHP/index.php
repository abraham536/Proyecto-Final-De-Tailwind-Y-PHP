<?php
include 'db.php'; 

// Verificador de conexión
if (!isset($conexion)) {
    if (isset($con)) $conexion = $con;
    elseif (isset($conn)) $conexion = $conn;
}

$busqueda = "";
$where = "";

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $busqueda = $_GET['q'];
    $q_segura = mysqli_real_escape_string($conexion, $busqueda);
    $where = "WHERE nombre LIKE '%$q_segura%' OR categoria LIKE '%$q_segura%'";
}

$query = "SELECT * FROM menu $where";
$sql_resultado = mysqli_query($conexion, $query);

$resultados = [];
if ($sql_resultado && mysqli_num_rows($sql_resultado) > 0) {
    while($fila = mysqli_fetch_assoc($sql_resultado)) {
        $resultados[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KillerChicken - Menú</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800 flex flex-col min-h-screen">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
            
            <div class="flex items-center gap-3">
                <div class="bg-red-600 text-white font-bold text-xl px-3 py-1 rounded">KC</div>
                <div>
                    <h1 class="text-2xl font-bold text-red-600 leading-none">KillerChicken</h1>
                    <span class="text-xs text-gray-500">El rey del sabor</span>
                </div>
            </div>

            <div class="flex items-center gap-4 md:order-last">
                <div class="relative cursor-pointer group" onclick="verCarrito()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-600 group-hover:text-red-600 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span id="contador-carrito" class="hidden absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center border-2 border-white animate-bounce">
                        0
                    </span>
                </div>
            </div>

            <nav class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="index.php" class="hover:text-red-600 transition">Inicio</a>
                <a href="#" class="hover:text-red-600 transition">Menú</a>
            </nav>

            <form action="index.php" method="GET" class="flex w-full md:w-auto shadow-sm">
                <input 
                    type="text" 
                    name="q" 
                    value="<?php echo htmlspecialchars($busqueda); ?>"
                    placeholder="Buscar" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500"
                >
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-r-lg hover:bg-red-700 transition font-medium">
                    Buscar
                </button>
            </form>

        </div>
    </header>

    <div class="relative bg-black h-64 overflow-hidden group">
        <img 
            src="https://thumbs.dreamstime.com/b/personaje-de-mascota-pollo-lindo-sosteniendo-hamburguesa-mientras-da-pulgares-hacia-arriba-una-es-especie-alimento-en-forma-pan-226327820.jpg"
            class="w-full h-full object-contain object-center brightness-75"
            alt="Pollo Killer"
        >
        <div class="absolute inset-0 flex items-end justify-center pb-4">
            <h2 class="text-2xl md:text-4xl font-bold text-white text-center drop-shadow-lg px-6 py-2 bg-black/40 rounded-lg backdrop-blur-sm mx-4 mb-2">
                <?php if($busqueda): ?>
                    Resultados: "<span class="text-red-400 italic"><?php echo htmlspecialchars($busqueda); ?></span>"
                <?php else: ?>
                    ¡Sabor Criminalmente Bueno! 🍗
                <?php endif; ?>
            </h2>
        </div>
    </div>

    <main class="max-w-7xl mx-auto px-6 py-12 flex-grow w-full">
        
        <div class="flex items-center justify-between mb-8 border-b border-gray-200 pb-4">
            <h3 class="text-2xl font-bold text-gray-800">Menú Disponible</h3>
            <span class="bg-red-100 text-red-800 text-xs font-semibold px-3 py-1 rounded-full">
                <?php echo count($resultados); ?> Platillos encontrados
            </span>
        </div>

        <?php if (count($resultados) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php 
                // Contador
                $contador = 0;
                foreach($resultados as $plato): 
                    $contador++;
                    $id_plato = isset($plato['id']) ? $plato['id'] : $contador;
                ?>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 border border-gray-100 flex flex-col">
                        
                        <div class="relative h-56">
                            <img src="<?php echo $plato['imagen']; ?>" alt="<?php echo $plato['nombre']; ?>" class="w-full h-full object-cover">
                            <span class="absolute top-3 right-3 bg-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full shadow-md uppercase tracking-wide">
                                <?php echo $plato['categoria']; ?>
                            </span>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="text-xl font-bold text-gray-900 leading-tight">
                                    <?php echo $plato['nombre']; ?>
                                </h4>
                                <span class="text-red-600 font-extrabold text-xl">
                                    $<?php echo $plato['precio']; ?>
                                </span>
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-6 flex-grow">
                                <?php echo $plato['descripcion']; ?>
                            </p>

                            <button 
                                onclick="agregarAlCarrito(<?php echo $id_plato; ?>, '<?php echo $plato['nombre']; ?>', '<?php echo $plato['precio']; ?>')"
                                class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg active:scale-95">
                                <span>Ordenar Ahora</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </button>

                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php else: ?>
            <div class="flex flex-col items-center justify-center py-20 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300">
                <div class="text-6xl mb-4 grayscale opacity-50">🐔</div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Ups, no encontramos eso.</h3>
                <p class="text-gray-500 mb-6 text-center max-w-md">No tenemos "<?php echo htmlspecialchars($busqueda); ?>" en el menú por ahora.</p>
                <a href="index.php" class="bg-gray-800 text-white px-8 py-3 rounded-lg hover:bg-black transition shadow-lg">Ver todo el menú</a>
            </div>
        <?php endif; ?>

    </main>

    <footer class="bg-gray-900 text-white py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-center md:text-left">
           <div>
               <div class="flex items-center justify-center md:justify-start gap-2 mb-4">
                     <div class="bg-red-600 text-white font-bold px-2 rounded">KC</div>
                     <h4 class="text-xl font-bold text-red-500">KillerChicken</h4>
               </div>
               <p class="text-gray-400 text-sm leading-relaxed">El sabor que mata el hambre.</p>
           </div>
           <div>
               <h4 class="font-bold mb-4 text-white">Enlaces Rápidos</h4>
               <ul class="space-y-2 text-sm text-gray-400">
                   <li><a href="#" class="hover:text-red-400 transition">Sucursales</a></li>
               </ul>
           </div>
           <div class="pt-4 md:pt-0">
               <p class="text-gray-500 text-sm">© 2025 KillerChicken Inc.</p>
           </div>
        </div>
    </footer>

    <script>
        // 1. Inicializamos el carrito
        let carrito = [];

        // 2. Función para AGREGAR productos
        function agregarAlCarrito(id, nombre, precio) {
            
            // 1. Convertimos a texto por seguridad
            let precioString = precio.toString();
            // 2. Le quitamos el signo de "$" y las comas ","
            precioString = precioString.replace('$', '').replace(',', '');
            // 3. Lo convertimos a número decimal
            let precioNum = parseFloat(precioString);

            // 4.Si esta fallando (es NaN), lo forzamos a 0 para que no rompa la web
            if (isNaN(precioNum)) {
                console.error("Error convirtiendo precio:", precio); // Esto te ayuda a ver errores en consola
                precioNum = 0; 
            }

            carrito.push({
                id: id,
                nombre: nombre,
                precio: precioNum
            });

            actualizarContador();

            // Notificación pequeña (Toast)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                background: '#fef2f2',
                color: '#991b1b'
            });
            Toast.fire({
                icon: 'success',
                title: nombre + ' agregado'
            });
        }

        // 3. Función para ELIMINAR productos
        function eliminarDelCarrito(indice) {
            carrito.splice(indice, 1);
            actualizarContador();
            
            if (carrito.length > 0) {
                verCarrito();
            } else {
                Swal.close();
            }
        }

        // 4. Función para ACTUALIZAR
        function actualizarContador() {
            const contador = document.getElementById('contador-carrito');
            const cantidad = carrito.length;

            if (cantidad > 0) {
                contador.innerText = cantidad;
                contador.classList.remove('hidden');
                contador.classList.add('flex');
                
                contador.classList.remove('animate-bounce');
                void contador.offsetWidth; 
                contador.classList.add('animate-bounce');
            } else {
                contador.classList.add('hidden');
                contador.classList.remove('flex');
            }
        }

        // 5. Función VER CARRITO Y PAGAR
        function verCarrito() {
            if (carrito.length === 0) {
                Swal.fire({
                    title: 'Tu canasta está vacía',
                    text: '¡Agrega unos pollos antes de pagar!',
                    icon: 'warning',
                    confirmButtonColor: '#dc2626'
                });
                return;
            }

            let total = 0;
            let listaHTML = '<div class="divide-y divide-gray-200 max-h-60 overflow-y-auto pr-2">';

            carrito.forEach((item, index) => {
                total += item.precio;
                listaHTML += `
                    <div class="flex justify-between items-center py-3">
                        <div class="text-left">
                            <p class="font-bold text-gray-800">${item.nombre}</p>
                            <p class="text-sm text-gray-500">$${item.precio.toFixed(2)}</p>
                        </div>
                        
                        <button onclick="eliminarDelCarrito(${index})" 
                                class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-full transition" 
                                title="Quitar este producto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                `;
            });
            listaHTML += '</div>';

            Swal.fire({
                title: '<strong>Resumen de tu Pedido</strong>',
                html: `
                    <div class="text-sm text-gray-600 mb-2">Revisa tus productos antes de pagar:</div>
                    ${listaHTML}
                    <div class="mt-4 pt-4 border-t-2 border-gray-800 flex justify-between items-center">
                        <span class="font-bold text-xl text-gray-800">TOTAL:</span>
                        <span class="font-extrabold text-2xl text-red-600">$${total.toFixed(2)}</span>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '💸 Pagar Ahora',
                confirmButtonColor: '#16a34a',
                cancelButtonText: 'Seguir pidiendo',
                cancelButtonColor: '#4b5563',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    enviarPedidoA_BD(carrito, total);
                }
            });
        }

        // 6. Función ENVIAR DATOS A PHP
        function enviarPedidoA_BD(datosCarrito, total) {
            Swal.fire({
                title: 'Procesando pago...',
                text: 'Por favor espera',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch('procesar_compra.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    productos: datosCarrito,
                    total_venta: total
                })
            })
            .then(response => response.text())
            .then(data => {
                console.log("Respuesta del servidor:", data); 
                
                if(data.trim() === "Exito" || data.includes("Exito")) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Pago Exitoso!',
                        text: 'Tu pedido ha sido registrado en la cocina.',
                        confirmButtonColor: '#dc2626'
                    });
                    
                    carrito = [];
                    actualizarContador();
                } else {
                    Swal.fire('Error', 'El servidor respondió: ' + data, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'No se pudo conectar con el servidor', 'error');
                console.error('Error:', error);
            });
        }
    </script>

</body>
</html>
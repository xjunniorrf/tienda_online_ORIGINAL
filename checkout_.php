<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago PayPal</title>
    <script src=""></script> <!-- Aquí va el SDK de PayPal -->
</head>

<body>
    <div id="paypal-button-container"></div>
     <!--Configuración del botón de Paypal-->
    <script>
        paypal.Buttons({
            //Estilo de botón
            style:{
                color: 'blue',
                shape: 'pill',
                label: 'pay'
            },
            //Creación de la orden
            createOrder: function(data, actions){
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: 100
                        }
                    }]
                });
            },
            //Aprobación de la Orden

            onApprove: function(data, actions){
                actions.order.capture().then(function (detalles){
                    window.location.href="completado.html"

                });

            },
            //Cancelación de la orden
            onCancel: function(data){
                alert("Pago cancelado");
                console.log(data);
            }
            //Renderizar el botón
        }).render('#paypal-button-container');
    </script>

</body>

</html>
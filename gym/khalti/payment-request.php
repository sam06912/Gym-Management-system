<?php
session_start();
if (isset($_POST['submit'])) {
    $amount = $_POST['inputAmount4'] * 100;
    $purchase_order_id = $_POST['inputPurchasedOrderId4'];
    $purchase_order_name = $_POST['inputPurchasedOrderName'];
    $id = $_POST['inputId'];
    $name = $_POST['inputName'];
    $email = $_POST['inputEmail'];
    $phone = $_POST['inputPhone'];

    if (empty($amount) || empty($purchase_order_id) || empty($purchase_order_name) || empty($name) || empty($email) || empty($phone) || empty($id)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "All fields are required",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    if (!is_numeric($amount)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "Amount must be a number",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    if (!is_numeric($phone)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "Phone must be a number",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "Email is not valid",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    $postFields = array(
        "return_url" => "http://localhost/gym5/gym/",
        "website_url" => "http://localhost/gym5/gym/",
        "amount" => $amount,
        "purchase_order_id" => $purchase_order_id,
        "purchase_order_name" => $purchase_order_name,
        "customer_info" => array(
            "id" => $id,
            "name" => $name,
            "email" => $email,
            "phone" => $phone
        )
    );

    $jsonData = json_encode($postFields);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/initiate/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $jsonData,
        CURLOPT_HTTPHEADER => array(
            'Authorization: key cccedf4cd9d04f17b76dd7d9efb1e97f',
            'Content-Type: application/json',
        ),
    ));

    $response = curl_exec($curl);



    if (curl_errno($curl)) {
        echo 'Error:' . curl_error($curl);
    } else {
        $responseArray = json_decode($response, true);
        if (isset($responseArray['error'])) {
            echo 'Error: ' . $responseArray['error'];
        } elseif (isset($responseArray['payment_url'])) {
            // First make the AJAX call, then redirect
            echo '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
        $.ajax({
            url: "../handle_booking.php",
            type: "POST",
            data: {
                action: "addtomembership",
                user_id: ' . json_encode($id) . ',
                package_id: ' . json_encode($purchase_order_id) . '
            },
            success: function(response) {
                console.log("Booking response:", response);
                // Redirect after successful AJAX call
                window.location.href = "' . $responseArray['payment_url'] . '";
            },
            error: function(xhr, status, error) {
                console.error("Error booking package:", error);
                alert("Failed to book package. Please try again.");
                // Still redirect even if AJAX fails (optional)
                window.location.href = "' . $responseArray['payment_url'] . '";
            }
        });
        </script>';
        } else {
            echo 'Unexpected response: ' . $response;
        }
    }
    curl_close($curl);
}

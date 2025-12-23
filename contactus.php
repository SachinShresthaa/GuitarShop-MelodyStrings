<?php
include "header.php";
?>
<?php
include "connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $comment = $_POST['comment'];

    // Insert into db
    $q = "INSERT INTO messages(name, email, phone, comment) VALUES('$name','$email','$phone','$comment')";
    mysqli_query($conn, $q);

    echo "<script>alert('Thanks for contacting us!');window.location.href='contact.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            margin:0px;
            
        }

        .contact-container {
            border-radius: 11px;
            padding: 90px 580px;
            max-width: 660px;   
            width: 100%;
            padding-top: 50px;
        }

        .contact-title {
            font-size: 35.2px;
            font-weight: 600;
            color: #333;
            text-align: center;
            margin-bottom: 44px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-row {
            display: flex;
            gap: 50px;
            margin-bottom: 22px;
        }

        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }

        .form-input {
            width: 100%;
            padding: 16.5px 19.8px;
            border: 1.65px solid #ddd;
            border-radius: 6.6px;
            font-size: 16.5px;
            color: #333;
            background-color: #fff;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            outline: none;
        }

        .form-input::placeholder {
            color: #999;
            font-size: 16.5px;
        }

        .form-input:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 3.3px rgba(255, 107, 107, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 132px;
            font-family: inherit;
        }

        .submit-btn {
            background-color: #333;
            color: white;
            border: none;
            padding: 16.5px 33px;
            font-size: 16.5px;
            font-weight: 600;
            border-radius: 6.6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin-top: 11px;
        }

        .submit-btn:hover {
            background-color: #222;
            transform: translateY(-1.1px);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .contact-container {
                padding: 33px 22px;
                margin: 11px;
            }
            
            .contact-title {
                font-size: 28.6px;
                margin-bottom: 33px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-row .form-group {
                margin-bottom: 22px;
            }
            
            .form-input {
                padding: 14.3px 16.5px;
                font-size: 15.4px;
            }
            
            .submit-btn {
                padding: 14.3px 28.6px;
                font-size: 15.4px;
            }
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <h1 class="contact-title">Contact</h1>
        
        <form class="contact-form" onsubmit="handleSubmit(event)">
            <div class="form-row">
                <div class="form-group">
                    <input type="text" class="form-input" placeholder="Name" required>
                </div>
                <div class="form-group">
                    <input type="email" class="form-input" placeholder="Email *" required>
                </div>
            </div>
            
            <div class="form-group">
                <input type="tel" class="form-input" placeholder="Phone number">
            </div>
            
            <div class="form-group">
                <textarea class="form-input form-textarea" placeholder="Comment"></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Send</button>
        </form>
    </div>

    <script>
        function handleSubmit(event) {
            event.preventDefault();
            
            // Get form data
            const formData = new FormData(event.target);
            const name = event.target.querySelector('input[placeholder="Name"]').value;
            const email = event.target.querySelector('input[placeholder="Email *"]').value;
            const phone = event.target.querySelector('input[placeholder="Phone number"]').value;
            const comment = event.target.querySelector('textarea[placeholder="Comment"]').value;
            
            // Simple validation
            if (!name.trim() || !email.trim()) {
                alert('Please fill in the required fields (Name and Email)');
                return;
            }
            
            // Simulate form submission
            const submitBtn = event.target.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                alert('Thank you for your message! We will get back to you soon.');
                event.target.reset();
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 1500);
        }
    </script>
</body>
</html>
<?php
include "footer.php";
?>
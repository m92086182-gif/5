<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Express SMS - Secure Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* نفس الأنماط السابقة مع تعديلات بسيطة */
        :root {
            --primary-dark: #1A043A;
            --primary-light: #7A2FF7;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Inter', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('background.jpg') center/cover no-repeat fixed;
            padding: 20px;
            position: relative;
        }

        /* الأنماط الأساسية تبقى كما هي */
        /* ... */

    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo -->
        <div class="logo">
            <i class="fas fa-comment-alt"></i>
            <h1>Express SMS</h1>
        </div>
        
        <!-- Login Form -->
        <form action="process_login.php" method="post" class="login-form">
            <div class="form-title">Secure Login Portal</div>
            
            <?php if(isset($_GET['error'])): ?>
            <div class="error-message" style="color: #ff6b6b; text-align: center; margin-bottom: 15px;">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
            <?php endif; ?>
            
            <!-- Username -->
            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input 
                    type="text" 
                    name="username" 
                    class="input-field" 
                    placeholder="Username" 
                    required
                    autocomplete="username"
                    value="Expresssms"
                >
            </div>
            
            <!-- Password -->
            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input 
                    type="password" 
                    name="password" 
                    class="input-field" 
                    placeholder="Password" 
                    required
                    autocomplete="current-password"
                    value="administration#8qwF481"
                >
            </div>
            
            <!-- Security Question -->
            <div class="security-box">
                <p class="question-text" id="question-text">What is 2 + 2 = ?</p>
                <input 
                    type="number" 
                    name="captcha" 
                    id="security-answer" 
                    class="answer-input" 
                    placeholder="Enter answer" 
                    required
                >
            </div>
            
            <!-- Login Button -->
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i>
                Sign In
            </button>
            
            <!-- Footer -->
            <div class="footer">
                Secure Login System • © 2025 Express SMS
            </div>
        </form>
    </div>

    <script>
        // نفس السكريبت السابق
        document.addEventListener('DOMContentLoaded', function() {
            function generateSecurityQuestion() {
                const operations = ['+', '-', '×'];
                const operation = operations[Math.floor(Math.random() * operations.length)];
                let num1, num2, answer;
                
                switch(operation) {
                    case '+':
                        num1 = Math.floor(Math.random() * 15) + 5;
                        num2 = Math.floor(Math.random() * 15) + 5;
                        answer = num1 + num2;
                        break;
                    case '-':
                        num1 = Math.floor(Math.random() * 20) + 10;
                        num2 = Math.floor(Math.random() * 10) + 1;
                        if (num2 > num1) {
                            [num1, num2] = [num2, num1];
                        }
                        answer = num1 - num2;
                        break;
                    case '×':
                        num1 = Math.floor(Math.random() * 7) + 3;
                        num2 = Math.floor(Math.random() * 5) + 2;
                        answer = num1 * num2;
                        break;
                }
                
                const displayOp = operation === '×' ? '×' : operation;
                const question = `What is ${num1} ${displayOp} ${num2} = ?`;
                document.getElementById('question-text').textContent = question;
                
                const answerField = document.getElementById('security-answer');
                answerField.setAttribute('data-correct', answer);
                answerField.value = '';
                answerField.placeholder = 'Enter answer';
            }
            
            generateSecurityQuestion();
            setInterval(generateSecurityQuestion, 60000);
        });
    </script>
</body>
</html>
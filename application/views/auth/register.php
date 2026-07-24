<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LayarSantai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361d9ff;
            --dark: #141414;
            --darker: #0a0a0a;
            --light: #ffffff;
            --gray: #808080;
        }
        
        body {
            background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
            color: var(--light);
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .register-container {
            background-color: rgba(20, 20, 20, 0.9);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            border: 1px solid #333;
        }
        
        .brand {
            color: var(--primary);
            font-size: 2.5rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-control {
            background-color: #2a2a2a;
            border: 1px solid #444;
            color: var(--light);
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }
        
        .form-control:focus {
            background-color: #2a2a2a;
            border-color: var(--primary);
            color: var(--light);
            box-shadow: 0 0 0 0.2rem rgba(9, 57, 229, 0.25);
        }
        
        .btn-register {
            background-color: var(--primary);
            border: none;
            padding: 12px;
            font-weight: bold;
            width: 100%;
            margin-top: 10px;
            border-radius: 6px;
            transition: background-color 0.3s;
        }
        
        .btn-register:hover {
            background-color: #4361d9ff;
        }
        
        .register-links {
            text-align: center;
            margin-top: 20px;
        }
        
        .register-links a {
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .register-links a:hover {
            color: var(--primary);
        }
        
        .alert {
            border-radius: 6px;
            margin-bottom: 20px;
            border: none;
        }
        
        .form-label {
            color: var(--light);
            font-weight: 500;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <form method="post" action="<?php echo site_url('auth/register'); ?>">
    <!-- form fields -->
</form>
    <div class="container">
        <div class="register-container">
            <div class="brand">
                <i class="fas fa-play-circle"></i> LayarSantai
            </div>
            
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?php echo $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="<?php echo site_url('auth/register'); ?>">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo set_value('username'); ?>" required>
                    <?php echo form_error('username', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo set_value('email'); ?>" required>
                    <?php echo form_error('email', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <?php echo form_error('password', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    <?php echo form_error('confirm_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                </div>
                
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus me-2"></i>Register
                </button>
            </form>
            
            <div class="register-links">
                <a href="<?php echo site_url('auth/login'); ?>">Already have an account? Login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

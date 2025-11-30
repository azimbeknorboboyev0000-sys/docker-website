<?php
    include_once 'checking.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalani Ishlash - Programming Platform</title>
    <link rel="stylesheet" href="css/yuborish.css">
</head>
<body>
    <!-- Fixed Header -->
    <div class="header">
        <div class="header-content">
            <div class="logo-section">
                <img src="css/img7.png" alt="Logo" onerror="this.style.display='none'">
                <div class="logo-text">CodeSniper</div>
            </div>
            <div class="nav-links">
                <a href="index.php">Bosh Sahifa</a>
                <a href="maslalar.php">Masalalar</a>
                <a href="contest.php">Contest</a>
                <a href="natijalar.php">Natijalar</a>
                <a href="logout.php" class="logout-btn">Chiqish</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Sub Navigation -->
        <div class="sub-nav">
            <div class="sub-nav-links">
                <a href="masala.php">Masala</a>
                <a href="yuborish.php">Yuborish</a>
                <a href="statistika.php">Statistika</a>
            </div>
        </div>

        <!-- Problem Section -->
        <div class="problem-section">
            <h1 class="problem-title">Masalani Yechish</h1>
            
            <form class="code-form" method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="language">Dasturlash Tilini Tanlang</label>
                    <div class="language-selector">
                        <select id="language" name="language" class="form-input">
                            <option value="">Tilni tanlang...</option>
                            <option value="cpp">C++</option>
                            <option value="java">Java</option>
                            <option value="python">Python</option>
                            <option value="javascript">JavaScript</option>
                            <option value="csharp">C#</option>
                            <option value="php">PHP</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="code">Kodingizni Kiriting</label>
                    <textarea 
                        id="code" 
                        name="code" 
                        class="form-input code-textarea" 
                        placeholder="Bu yerga kodingizni yozing..."
                        required
                    ></textarea>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-submit">Yuborish</button>
                    <button type="button" class="btn btn-test">Test Qilish</button>
                    <button type="reset" class="btn btn-reset">Tozalash</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add smooth scrolling and interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add ripple effect to buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Auto-resize textarea
            const textarea = document.getElementById('code');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = Math.max(200, this.scrollHeight) + 'px';
                });
            }

            // Language-specific code templates
            const languageSelect = document.getElementById('language');
            const codeTextarea = document.getElementById('code');
            
            const templates = {
                cpp: `#include <iostream>
using namespace std;

int main() {
    // Kodingizni bu yerga yozing
    
    return 0;
}`,
                java: `public class Solution {
    public static void main(String[] args) {
        // Kodingizni bu yerga yozing
        
    }
}`,
                python: `# Kodingizni bu yerga yozing

def solve():
    pass

if __name__ == "__main__":
    solve()`,
                javascript: `// Kodingizni bu yerga yozing

function solve() {
    
}

solve();`,
                csharp: `using System;

class Program {
    static void Main() {
        // Kodingizni bu yerga yozing
        
    }
}`,
                php: `<?php
// Kodingizni bu yerga yozing

?>`
            };

            if (languageSelect && codeTextarea) {
                languageSelect.addEventListener('change', function() {
                    const selectedLang = this.value;
                    if (templates[selectedLang] && codeTextarea.value.trim() === '') {
                        codeTextarea.value = templates[selectedLang];
                        codeTextarea.style.height = 'auto';
                        codeTextarea.style.height = Math.max(200, codeTextarea.scrollHeight) + 'px';
                    }
                });
            }
        });
    </script>

    <style>
        /* Ripple effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</body>
</html>
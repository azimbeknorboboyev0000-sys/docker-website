<?php
include_once 'ximoya.php';

// Runtimes-ni olish
function getRuntimes() {
    $url = "http://api.sampc.uz/api/v2/runtimes";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

$runtimes = getRuntimes();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masala Yuborish - LoginUz</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #334155;
            padding: 2rem;
        }

        /* Fixed Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            height: 70px;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #10b981, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-item {
            padding: 0.5rem 1rem;
            text-decoration: none;
            color: white;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .nav-item:nth-child(odd) {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .nav-item:nth-child(even) {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .nav-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Main Content */
        .main-content {
            margin-top: 70px;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
            padding: 2rem 0;
        }

        .form-container {
            background: linear-gradient(145deg, #ffffff, #f1f5f9);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #3b82f6, #10b981);
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .form-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #10b981, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #64748b;
            font-size: 1.1rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .form-section {
            background: rgba(248, 250, 252, 0.8);
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1.5rem;
        }

        .section-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
        }

        .language-icon {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .code-icon {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .input-icon {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }

        .form-select {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 3rem;
        }

        .form-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        .code-editor {
            position: relative;
        }

        .form-textarea {
            width: 100%;
            padding: 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
            resize: vertical;
            line-height: 1.6;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        .form-textarea::placeholder {
            color: #94a3b8;
            font-style: italic;
        }

        .code-textarea {
            min-height: 300px;
            background: #1e293b;
            color:rgb(1, 28, 64);
            border-color: #475569;
        }

        .code-textarea:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .stdin-textarea {
            min-height: 150px;
        }

        .editor-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.75rem 1rem;
            background: rgba(30, 41, 59, 0.95);
            border-radius: 8px;
            color: #e2e8f0;
            font-size: 0.85rem;
        }

        .editor-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .line-numbers {
            color: #64748b;
        }

        .submit-section {
            margin-top: 2rem;
            text-align: center;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem 3rem;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Loading state */
        .loading .submit-btn {
            pointer-events: none;
        }

        .loading .submit-btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .header-content {
                padding: 0 1rem;
            }

            .nav-menu {
                gap: 0.5rem;
            }

            .nav-item {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }

            .form-container {
                padding: 2rem;
            }

            .form-header h1 {
                font-size: 2rem;
            }

            .code-textarea {
                min-height: 250px;
            }

            .submit-btn {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
        }

        /* Accessibility improvements */
        .form-select:focus,
        .form-textarea:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
        }

        /* Status indicators */
        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }

        .status-ready {
            background: #10b981;
        }

        .status-typing {
            background: #f59e0b;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body>
      
  
    <div >
         <?php include_once 'menu2.php'; ?>
    </div>

    <div class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h1><i class="fas fa-rocket"></i> Masalani Yuborish</h1>
                <p>Kodingizni yozing va bajarib ko'ring</p>
            </div>

            <form action="natija.php?id=<?php echo $_GET['id'] ?>" method="POST" id="codeForm">
                <div class="form-grid">
                    <!-- Language Selection Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <div class="section-icon language-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            Dasturlash tili va versiyasi
                        </div>
                        
                        <div class="form-group">
                            <label for="language" class="form-label">
                                <span class="status-indicator status-ready"></span>
                                Til va Versiya tanlang
                            </label>
                            <select name="language_version" id="language" class="form-select" required>
                                <option value="">Tanlang...</option>
                                <?php if (!empty($runtimes)): ?>
                                    <?php foreach ($runtimes as $item): ?>
                                        <option value="<?= htmlspecialchars($item['language']) . '|' . htmlspecialchars($item['version']) ?>">
                                            <?= htmlspecialchars($item['language']) . ' (' . htmlspecialchars($item['version']) . ')' ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>Tillar yuklanmadi</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Code Editor Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <div class="section-icon code-icon">
                                <i class="fas fa-file-code"></i>
                            </div>
                            Kod muharriri
                        </div>

                        <div class="form-group">
                            <label for="code" class="form-label">
                                <span class="status-indicator status-ready" id="codeStatus"></span>
                                Kodingizni yozing
                            </label>
                            
                            <div class="code-editor">
                                <div class="editor-controls">
                                    <div class="editor-info">
                                        <span class="line-numbers">Qatorlar: <span id="lineCount">1</span></span>
                                        <span>Belgilar: <span id="charCount">0</span></span>
                                    </div>
                                    <div>
                                        <i class="fas fa-expand-alt" title="Kengaytirish"></i>
                                    </div>
                                </div>
                                
                                <textarea 
                                    name="code" 
                                    id="code" 
                                    class="form-textarea code-textarea" 
                                                                placeholder="Bu yerga kodingizni yozing...
                            // Masalan:
                            #include <iostream>
                            using namespace std;

                            int main() {
                                cout << \"Hello World!\" << endl;
                                return 0;
                            }" 
                                    required
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="problem_id" value="<?php echo $_GET['id'] ?>"> <!-- Dinamik yuboriladi -->


                    <!-- Input Section 
                    <div class="form-section">
                        <div class="section-title">
                            <div class="section-icon input-icon">
                                <i class="fas fa-keyboard"></i>
                            </div>
                            Standart kirish (stdin)
                        </div>

                        <div class="form-group">
                            <label for="stdin" class="form-label">
                                <span class="status-indicator status-ready"></span>
                                Test ma'lumotlari (ixtiyoriy)
                            </label>
                            <textarea 
                                name="stdin" 
                                id="stdin" 
                                class="form-textarea stdin-textarea" 
                                placeholder="Agar dasturingiz kirish ma'lumotlarini talab qilsa, bu yerga yozing...

Masalan:
5
1 2 3 4 5"
                            ></textarea>
                        </div>
                    </div>
                </div>-->

                <div class="submit-section">
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        Kodni Yuborish
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Form validation and enhancements
        const form = document.getElementById('codeForm');
        const codeTextarea = document.getElementById('code');
        const languageSelect = document.getElementById('language');
        const submitBtn = document.getElementById('submitBtn');
        const lineCount = document.getElementById('lineCount');
        const charCount = document.getElementById('charCount');
        const codeStatus = document.getElementById('codeStatus');

        // Update line and character count
        function updateCodeStats() {
            const code = codeTextarea.value;
            const lines = code.split('\n').length;
            const chars = code.length;
            
            lineCount.textContent = lines;
            charCount.textContent = chars;
            
            // Update status indicator
            if (chars > 0) {
                codeStatus.className = 'status-indicator status-typing';
            } else {
                codeStatus.className = 'status-indicator status-ready';
            }
        }

        // Code editor enhancements
        codeTextarea.addEventListener('input', updateCodeStats);
        codeTextarea.addEventListener('keydown', function(e) {
            // Tab key support
            if (e.key === 'Tab') {
                e.preventDefault();
                const start = this.selectionStart;
                const end = this.selectionEnd;
                this.value = this.value.substring(0, start) + '    ' + this.value.substring(end);
                this.selectionStart = this.selectionEnd = start + 4;
            }
        });

        // Form submission with loading state
        form.addEventListener('submit', function(e) {
            const language = languageSelect.value;
            const code = codeTextarea.value.trim();
            
            if (!language) {
                e.preventDefault();
                alert('Iltimos, dasturlash tilini tanlang!');
                languageSelect.focus();
                return;
            }
            
            if (!code) {
                e.preventDefault();
                alert('Iltimos, kodni kiriting!');
                codeTextarea.focus();
                return;
            }
            
            // Show loading state
            document.body.classList.add('loading');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Yuborilmoqda...';
        });

        // Language change handler
        languageSelect.addEventListener('change', function() {
            const selectedLanguage = this.value.split('|')[0];
            
            // Add basic syntax highlighting classes or templates
            if (selectedLanguage.toLowerCase().includes('python')) {
                codeTextarea.placeholder = `# Python kodi
print("Hello World!")

# Kirish uchun:
# n = int(input())
# print(f"Natija: {n}")`;
            } else if (selectedLanguage.toLowerCase().includes('java')) {
                codeTextarea.placeholder = `// Java kodi
public class Main {
    public static void main(String[] args) {
        System.out.println("Hello World!");
    }
}`;
            } else if (selectedLanguage.toLowerCase().includes('c++') || selectedLanguage.toLowerCase().includes('cpp')) {
                codeTextarea.placeholder = `// C++ kodi
#include <iostream>
using namespace std;

int main() {
    cout << "Hello World!" << endl;
    return 0;
}`;
            } else {
                codeTextarea.placeholder = "Bu yerga kodingizni yozing...";
            }
        });

        // Auto-save functionality (optional)
        let autoSaveTimer;
        function autoSave() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                const formData = {
                    language: languageSelect.value,
                    code: codeTextarea.value,
                    stdin: document.getElementById('stdin').value
                };
                sessionStorage.setItem('codeSubmissionDraft', JSON.stringify(formData));
            }, 200);
        
        }

        // Load saved draft
        function loadDraft() {
            const draft = sessionStorage.getItem('codeSubmissionDraft');
            if (draft) {
                try {
                    const data = JSON.parse(draft);
                    if (data.language) languageSelect.value = data.language;
                    if (data.code) codeTextarea.value = data.code;
                    if (data.stdin) document.getElementById('stdin').value = data.stdin;
                    updateCodeStats();
                } catch (e) {
                    console.log('Draft yuklashda xatolik');
                }
            }
        }

        // Event listeners for auto-save
        codeTextarea.addEventListener('input', autoSave);
        languageSelect.addEventListener('change', autoSave);
        document.getElementById('stdin').addEventListener('input', autoSave);

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadDraft();
            updateCodeStats();
            
            // Clear draft on successful submission
            form.addEventListener('submit', function() {
                setTimeout(() => {
                    sessionStorage.removeItem('codeSubmissionDraft');
                }, 1000);
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+Enter to submit
            if (e.ctrlKey && e.key === 'Enter') {
                e.preventDefault();
                form.submit();
            }
            
            // Ctrl+S to save draft
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                autoSave();
                
                // Show saved indication
                const originalText = submitBtn.textContent;
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Saqlandi';
                setTimeout(() => {
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kodni Yuborish';
                }, 1500);
            }
        });
    </script>
</body>
</html>
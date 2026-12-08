<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Test Gemini AI - WriteSmart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f0ff;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
        }

        textarea {
            width: 100%;
            height: 220px;
            padding: 15px;
            box-sizing: border-box;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        button {
            margin-top: 15px;
            padding: 12px 25px;
            background: #7c4dff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #result {
            margin-top: 25px;
            padding: 20px;
            background: #f4f4f4;
            border-radius: 10px;
            white-space: pre-wrap;
            display: none;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Test WriteSmart Gemini AI</h1>

    <p>Masukkan essay yang mempunyai beberapa kesalahan grammar.</p>

    <textarea id="writingContent">Social media have become an important part of teenagers life. Many student spends too much time using social media platform. They enjoys watching videos, sharing photos and communicate with their friends.</textarea>

    <br>

    <button id="analyzeButton" onclick="analyzeWriting()">
        Test AI Assistant
    </button>

    <div id="result"></div>

</div>


<script>

async function analyzeWriting() {

    const writingContent =
        document.getElementById('writingContent').value;

    const button =
        document.getElementById('analyzeButton');

    const result =
        document.getElementById('result');

    if (writingContent.trim() === '') {
        alert('Please enter writing content.');
        return;
    }

    button.disabled = true;
    button.innerText = 'Analysing...';

    result.style.display = 'block';
    result.classList.remove('error');
    result.innerText = 'Gemini is analysing your writing...';

    try {

        const response = await fetch(
            "{{ route('writing.analyze') }}",
            {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN":
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).getAttribute('content')
                },

                body: JSON.stringify({
                    writing_content: writingContent
                })
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.error ||
                data.message ||
                'Something went wrong.'
            );
        }

        result.innerText =
            JSON.stringify(data.analysis, null, 2);

    } catch (error) {

        result.classList.add('error');

        result.innerText =
            "ERROR:\n" + error.message;

    } finally {

        button.disabled = false;
        button.innerText = 'Test AI Assistant';
    }
}

</script>

</body>
</html>
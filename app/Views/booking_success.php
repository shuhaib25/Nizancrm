<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed | Nizan Makeovers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-slate-900 text-slate-200">
    
    <div class="max-w-md w-full text-center space-y-6">
        <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center mx-auto shadow-green-500/50 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-4xl font-bold font-playfair text-white">Booking Received!</h1>
        
        <p class="text-slate-400">
            Thank you for choosing Nizan Makeovers. <br>
            Your advance payment details have been recorded. We will contact you shortly to confirm.
        </p>

        <div class="pt-6">
            <a href="<?= base_url('booking') ?>" class="text-amber-500 hover:text-amber-400 font-bold underline decoration-2 underline-offset-4">
                Make another booking
            </a>
        </div>
    </div>

</body>
</html>

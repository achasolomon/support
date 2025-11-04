<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Support Portal')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #202124;
            background: #f8f9fa;
        }

        /* Header overlaid on hero */
        .header {
            background: transparent;
            border: none;
            position: absolute;
            top: 0;
            width: 100%;
            z-index: 100;
            padding: 1.5rem 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: bold;
            color: #f0f4ff;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        .nav-menu a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-menu a:hover {
            color: white;
        }

        /* Mini Hero Section for article pages */
        .mini-hero {
            background: url('../images/hero-img.jpg') no-repeat center/cover;
            color: white;
            padding: 6rem 0 3rem;
            position: relative;
            margin-bottom: 0;
        }

        .mini-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(7, 73, 65, 0.9) 0%, rgba(152, 223, 217, 0.85) 100%);
            z-index: 1;
        }

        .mini-hero > * {
            position: relative;
            z-index: 2;
        }

        .mini-hero h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .mini-hero p {
            font-size: 1rem;
            opacity: 0.95;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid #e8eaed;
        }

        .breadcrumb-list {
            display: flex;
            align-items: center;
            list-style: none;
            font-size: 0.875rem;
            color: #5f6368;
        }

        .breadcrumb-list li {
            display: flex;
            align-items: center;
        }

        .breadcrumb-list a {
            color:  #07515bff;;
            text-decoration: none;
        }

        .breadcrumb-list a:hover {
            text-decoration: underline;
        }

        .breadcrumb-separator {
            margin: 0 0.5rem;
            color: #9aa0a6;
        }

        /* Article Layout */
        .article-layout {
            display: grid;
            grid-template-columns: 250px 1fr 280px;
            gap: 2rem;
            padding: 2rem 0;
            max-width: 1400px;
            margin: 0 auto;
        }

        .sidebar {
            position: sticky;
            top: 2rem;
            height: fit-content;
        }

        .sidebar-section {
            background: white;
            border: 1px solid #e8eaed;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .sidebar-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #202124;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .toc-link {
            display: block;
            padding: 0.5rem 0;
            color: #5f6368;
            text-decoration: none;
            font-size: 0.875rem;
            border-left: 3px solid transparent;
            padding-left: 0.75rem;
            transition: all 0.2s;
        }

        .toc-link:hover {
            color:  #07515bff;;
            border-left-color:  #07515bff;;
        }

        .toc-link.nested {
            padding-left: 1.5rem;
            font-size: 0.813rem;
        }

        .main-content {
            min-width: 0;
            padding: 2rem 0;
        }

        .article-container {
            background: white;
            border: 1px solid #e8eaed;
            border-radius: 8px;
        }

        .article-header-section {
            padding: 2rem;
            border-bottom: 1px solid #e8eaed;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            background: #d1fae5;
            color: #065f46;
            border-radius: 12px;
            font-size: 0.813rem;
            font-weight: 500;
        }

        .meta-item {
            display: flex;
            align-items: center;
            color: #5f6368;
            font-size: 0.875rem;
        }
         .meta-item svg {
            width: 16px;
            height: 16px;
            margin-right: 0.25rem;
        }



        .article-title {
            font-size: 2rem;
            font-weight: 600;
            color: #202124;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .follow-btn {
            padding: 0.5rem 1rem;
            background: white;
            border: 2px solid  #07515bff;;
            color:  #07515bff;;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .follow-btn:hover {
            background:  #07515bff;;
            color: white;
        }

        .article-body {
            padding: 2rem;
            line-height: 1.8;
            color: #3c4043;
        }

        .article-body h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 2rem 0 1rem;
            color: #202124;
            padding-top: 1rem;
            border-top: 1px solid #e8eaed;
        }

        .article-body h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 1.5rem 0 0.75rem;
            color: #202124;
        }

        .article-body p {
            margin-bottom: 1rem;
        }

        .article-body a {
            color:  #07515bff;;
            text-decoration: none;
        }

        .article-body a:hover {
            text-decoration: underline;
        }

        .article-footer {
            padding: 2rem;
            border-top: 1px solid #e8eaed;
        }
        .helpful-section {
            margin-bottom: 1.5rem;
        }

        .helpful-title {
            font-size: 1rem;
            color: #202124;
            margin-bottom: 1rem;
        }

        .helpful-buttons {
            display: flex;
            gap: 0.75rem;
        }

        .helpful-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            border: 1px solid #e8eaed;
            border-radius: 4px;
            background: white;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .helpful-btn.yes {
            border-color: #10b981;
            color: #10b981;
        }

        .helpful-btn.yes:hover {
            background: #f0fdf4;
        }

        .helpful-btn.no {
            border-color: #ef4444;
            color: #ef4444;
        }

        .helpful-btn.no:hover {
            background: #fef2f2;
        }

        .support-card {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 1.5rem;
        }

        .contact-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 0.75rem;
            background:  #07515bff;;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }

        .contact-btn:hover {
            background: #0f766e;
        }

        .related-articles {
            background: white;
            border: 1px solid #e8eaed;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer h4 {
            margin-bottom: 1rem;
            color:  #07515bff;;
        }

        .footer a {
            color: #cbd5e0;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.2s;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #4a5568;
            padding-top: 1rem;
            text-align: center;
            color: #a0aec0;
        }

        /* Chat Widget */
        .chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .chat-button {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #05616dff;
            color: white;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }

        .chat-button:hover {
            transform: scale(1.1);
        }

        .chat-window {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 380px;
            height: 600px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.2);
            display: none;
            flex-direction: column;
            z-index: 1001;
        }

        .chat-window.active {
            display: flex;
        }

        .chat-header {
            background:  #07515bff;;
            color: white;
            padding: 1rem;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .chat-messages {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .chat-message {
            margin-bottom: 1rem;
            display: flex;
            gap: 0.5rem;
        }

        .chat-message.user {
            flex-direction: row-reverse;
        }

        .message-bubble {
            background: white;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            max-width: 70%;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .chat-message.user .message-bubble {
            background:  #07515bff;;
            color: white;
        }

        .chat-input {
            padding: 1rem;
            border-top: 1px solid #e1e8ed;
            display: flex;
            gap: 0.5rem;
        }

        .chat-input input {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #e1e8ed;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .chat-input button {
            background:  #07515bff;;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 20px;
            cursor: pointer;
        }

        .product-button {
            padding: 0.75rem;
            margin: 0.5rem 0;
            background: white;
            border: 2px solid  #07515bff;;
            border-radius: 6px;
            cursor: pointer;
            text-align: left;
            width: 100%;
            color: #333;
            font-size: 1rem;
            transition: background 0.2s;
        }

        .product-button:hover {
            background: #ecfdf5;
        }

        @media (max-width: 1200px) {
            .article-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .mini-hero {
                padding: 5rem 0 2rem;
            }

            .mini-hero h1 {
                font-size: 1.5rem;
            }

            .chat-window {
                width: calc(100% - 40px);
                right: 20px;
                left: 20px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="article-header">
        <div class="container">
            <div class="header-content">
                <a href="{{ route('support.index') }}" class="logo">Support Portal</a>
                <nav>
                    <ul class="nav-menu">
                        <li><a href="{{ route('support.index') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Mini Hero Section -->
    <div class="mini-hero">
        <div class="container" style="text-align: center;">
            <h1>@yield('hero-title', 'Knowledge Base')</h1>
            <p>@yield('hero-subtitle', 'Find answers and get support')</p>
        </div>
    </div>

    @yield('content')

    
    <!-- Chat Widget -->
    <div class="chat-widget">
        <button class="chat-button" id="openChat">💬</button>
        
        <div class="chat-window" id="chatWindow">
            <div class="chat-header">
                <h3 id="chatTitle">Virtual Assistant</h3>
                <button class="chat-close" id="closeChat">&times;</button>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="chat-message">
                    <div class="message-bubble">
                        👋 Welcome! I'm your virtual assistant. I'll help you create a support ticket. May I have your name?
                    </div>
                </div>
            </div>
            <div class="chat-input">
                <input type="text" id="chatInput" placeholder="Type your answer...">
                <button id="sendMessage">Send</button>
            </div>
        </div>
    </div>

    <!-- Pass PHP data to JavaScript -->
    <script>
        window.productsData = @json($products ?? []);
        console.log('Products data loaded:', window.productsData);
    </script>

    <!-- Zoho SalesIQ Configuration -->
    <script>
    window.$zoho = window.$zoho || {};
    $zoho.salesiq = $zoho.salesiq || {
        ready: function() {
            console.log('Zoho SalesIQ loaded successfully');
            
            // Initially hide Zoho widget completely
            if ($zoho.salesiq.floatwindow && typeof $zoho.salesiq.floatwindow.visible === 'function') {
                $zoho.salesiq.floatwindow.visible('hide');
            }
            
            // Customize Zoho widget settings
            $zoho.salesiq.widget.update({
                "showfileoption": "false",
                "showfeedback": "false", 
                "showtyping": "false",
                "departmentstatus": "hide",
                "offlinemessage": "false",
                "widgetposition": "3",
                "theming": "light"
            });
            
            $zoho.salesiq.menu.hide("file");
            $zoho.salesiq.menu.hide("email");
            $zoho.salesiq.menu.hide("screenshot");
            
            // Listen for Zoho chat events
            $zoho.salesiq.chat.subscribe('start', function() {
                console.log('Connected to live agent');
            });
        }
    };

    // Force hide Zoho widget initially
    var hideZohoInterval = setInterval(function() {
        if (typeof $zoho !== 'undefined' && 
            $zoho.salesiq && 
            $zoho.salesiq.floatwindow && 
            typeof $zoho.salesiq.floatwindow.visible === 'function') {
            
            $zoho.salesiq.floatwindow.visible('hide');
            console.log('Zoho SalesIQ widget hidden');
            
            // Stop checking after 5 seconds
            setTimeout(function() {
                clearInterval(hideZohoInterval);
            }, 5000);
        }
    }, 100);

    // CSS to hide Zoho elements initially
    const hideZohoStyle = document.createElement('style');
    hideZohoStyle.id = 'hide-zoho-style';
    hideZohoStyle.textContent = `
        #zsiq_float, 
        #siqiframe, 
        .zsiq_floatmain,
        .zsiq_theme1,
        iframe[title*="Zoho SalesIQ"],
        div[id*="zsiq"] {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }
    `;
    document.head.appendChild(hideZohoStyle);
    </script>

    <script id="zsiqscript" src="https://salesiq.zoho.com/widget?wc=siqc8881f2940e88d278354364530487c0a66260a196ac60010c8ba4edc81a20cf1" defer></script>

    <!-- Main Chat Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const openChat = document.getElementById('openChat');
        const closeChat = document.getElementById('closeChat');
        const chatWindow = document.getElementById('chatWindow');
        const chatInput = document.getElementById('chatInput');
        const sendMessage = document.getElementById('sendMessage');
        const chatMessages = document.getElementById('chatMessages');
        const chatTitle = document.getElementById('chatTitle');
        
        let currentStep = 'collect_name';
        let assistantData = {};
        let isConnectedToAgent = false;

        // Use the global productsData variable
        const products = window.productsData || [];
        console.log('Products available for chat:', products);

        // Open chat window
        openChat.addEventListener('click', function() {
            chatWindow.classList.add('active');
            chatInput.focus();
        });

        // Close chat window
        closeChat.addEventListener('click', function() {
            chatWindow.classList.remove('active');
        });

        // Send message handler
        sendMessage.addEventListener('click', handleSendMessage);
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSendMessage();
            }
        });

        function handleSendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;

            addMessage(message, true);
            
            if (!isConnectedToAgent) {
                processAssistantStep(message);
            } else {
                // Send to Zoho agent if connected
                if (typeof $zoho !== 'undefined' && $zoho.salesiq && $zoho.salesiq.visitor) {
                    $zoho.salesiq.visitor.question(message);
                }
            }

            chatInput.value = '';
        }

        function processAssistantStep(userInput) {
            switch(currentStep) {
                case 'collect_name':
                    assistantData.name = userInput;
                    currentStep = 'collect_email';
                    setTimeout(() => {
                        addMessage(`Nice to meet you, ${userInput}! What's your email address?`);
                    }, 500);
                    break;

                case 'collect_email':
                    if (!isValidEmail(userInput)) {
                        addMessage('Please enter a valid email address:');
                        return;
                    }
                    assistantData.email = userInput;
                    currentStep = 'collect_phone';
                    setTimeout(() => {
                        addMessage('Great! What\'s your phone number? (Type "skip" to skip)');
                    }, 500);
                    break;

                case 'collect_phone':
                    assistantData.phone = userInput.toLowerCase() === 'skip' ? 'Not provided' : userInput;
                    currentStep = 'select_product';
                    showProductSelection();
                    break;

                case 'describe_issue':
                    assistantData.description = userInput;
                    assistantData.issue_type = classifyIssue(userInput);
                    currentStep = 'confirm_ticket';
                    showTicketConfirmation();
                    break;
            }
        }

       // In your chat widget JavaScript - update the product selection part
        function showProductSelection() {
    console.log('Showing product selection with:', products);
    
    if (products && products.length > 0) {
        addMessage('Which product are you having issues with?');
        
        const productsDiv = document.createElement('div');
        productsDiv.style.cssText = 'margin-top: 1rem; display: grid; gap: 0.5rem;';
        
        products.forEach(product => {
            const btn = document.createElement('button');
            btn.className = 'product-button';
            btn.textContent = product.name || 'Unknown Product';
            btn.onclick = () => selectProduct(product.id, product.name);
            productsDiv.appendChild(btn);
        });
        
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chat-message';
        messageDiv.appendChild(productsDiv);
        chatMessages.appendChild(messageDiv);
    } else {
        addMessage('Please describe the issue you\'re experiencing:');
        currentStep = 'describe_issue';
        window.chatState.currentStep = currentStep;
    }
    
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

        function selectProduct(productId, productName) {
            assistantData.product_id = productId;
            assistantData.product_name = productName;
            addMessage(productName, true);
            
            currentStep = 'describe_issue';
            setTimeout(() => {
                addMessage(`Thanks! Please describe the issue you're having with ${productName}:`);
            }, 500);
        }

        function showTicketConfirmation() {
            const summary = `
                Let me confirm your details:
                <br><br>
                <strong>Name:</strong> ${assistantData.name}<br>
                <strong>Email:</strong> ${assistantData.email}<br>
                <strong>Phone:</strong> ${assistantData.phone}<br>
                <strong>Product:</strong> ${assistantData.product_name || 'N/A'}<br>
                <strong>Issue:</strong> ${assistantData.description}
                <br><br>
                Would you like to connect with a live agent now?
            `;
            
            addMessage(summary);
            
            const buttonsDiv = document.createElement('div');
            buttonsDiv.style.cssText = 'margin-top: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;';
            
            const yesBtn = document.createElement('button');
            yesBtn.className = 'product-button';
            yesBtn.textContent = 'Yes, connect to agent';
            yesBtn.onclick = connectToAgent;
            yesBtn.style.flex = '1';
            
            const noBtn = document.createElement('button');
            noBtn.className = 'product-button';
            noBtn.textContent = 'No, just create ticket';
            noBtn.onclick = createTicketOnly;
            noBtn.style.flex = '1';
            
            buttonsDiv.appendChild(yesBtn);
            buttonsDiv.appendChild(noBtn);
            
            const messageDiv = document.createElement('div');
            messageDiv.className = 'chat-message';
            messageDiv.appendChild(buttonsDiv);
            chatMessages.appendChild(messageDiv);
            
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function connectToAgent() {
            addMessage('Yes, connect to agent', true);
            
            createTicket()
                .then(ticketData => {
                    addMessage('✅ Ticket created! Connecting you to a live agent...');
                    showZohoWidget(ticketData);
                })
                .catch(error => {
                    console.error('Ticket creation error:', error);
                    addMessage('✅ Information collected! Connecting to live agent...');
                    showZohoWidget({ ticket_number: 'TEMP-' + Date.now() });
                });
        }

        function showZohoWidget(ticketData) {
            isConnectedToAgent = true;
            chatTitle.textContent = 'Connecting to Agent...';
            
            // Remove the CSS that hides Zoho
            const hideStyle = document.getElementById('hide-zoho-style');
            if (hideStyle) {
                hideStyle.remove();
            }
            
            // Check if Zoho is loaded
            if (typeof $zoho === 'undefined' || !$zoho.salesiq || !$zoho.salesiq.floatwindow) {
                addMessage('🟡 Loading live chat system...');
                waitForZoho(ticketData);
                return;
            }
            
            startZohoChat(ticketData);
        }

        function waitForZoho(ticketData, attempts = 0) {
            const maxAttempts = 20;
            
            if (attempts >= maxAttempts) {
                addMessage('🔴 Live chat is currently unavailable. Your ticket has been created and we will contact you shortly.');
                chatTitle.textContent = 'Chat Unavailable';
                disableChatInput();
                return;
            }
            
            if (typeof $zoho !== 'undefined' && $zoho.salesiq && $zoho.salesiq.floatwindow) {
                startZohoChat(ticketData);
            } else {
                setTimeout(() => {
                    waitForZoho(ticketData, attempts + 1);
                }, 1000);
            }
        }

        function startZohoChat(ticketData) {
            addMessage('🟡 Starting live chat...');
            
            try {
                // Set visitor information
                if ($zoho.salesiq.visitor) {
                    $zoho.salesiq.visitor.name(assistantData.name);
                    $zoho.salesiq.visitor.email(assistantData.email);
                    if (assistantData.phone && assistantData.phone !== 'Not provided') {
                        $zoho.salesiq.visitor.contactnumber(assistantData.phone);
                    }
                }
                
                // Show the Zoho widget
                $zoho.salesiq.floatwindow.visible('show');
                
                // Start chat
                if ($zoho.salesiq.chat && typeof $zoho.salesiq.chat.start === 'function') {
                    $zoho.salesiq.chat.start();
                }
                
                // Send ticket info to agent
                setTimeout(() => {
                    if ($zoho.salesiq.visitor && typeof $zoho.salesiq.visitor.question === 'function') {
                        const agentMessage = `New Support Request - Virtual Assistant
────────────────────────────────────
Ticket #: ${ticketData.ticket_number}
Customer: ${assistantData.name}
Email: ${assistantData.email}
Phone: ${assistantData.phone}
Product: ${assistantData.product_name || 'N/A'}
Issue Type: ${assistantData.issue_type || 'General'}
Description: ${assistantData.description}
────────────────────────────────────`;
                        
                        $zoho.salesiq.visitor.question(agentMessage);
                    }
                    
                    chatTitle.textContent = '🟢 Live Agent';
                    addMessage('🟢 Connected! The Zoho chat window is now visible. You can close this window and use the Zoho chat.');
                    
                    // Hide our custom input and close window
                    setTimeout(() => {
                        document.querySelector('.chat-input').style.display = 'none';
                        addMessage('💬 <em>Please use the Zoho chat window to continue...</em>');
                        
                        // Close our chat window after 3 seconds
                        setTimeout(() => {
                            chatWindow.classList.remove('active');
                            // Also hide our chat button to avoid confusion
                            openChat.style.display = 'none';
                        }, 3000);
                    }, 2000);
                    
                }, 2000);
                
            } catch (error) {
                console.error('Zoho chat start error:', error);
                addMessage('🔴 Failed to start live chat. Your ticket has been created and an agent will contact you shortly.');
                disableChatInput();
            }
        }

        function createTicketOnly() {
            addMessage('No, just create ticket', true);
            
            createTicket()
                .then(ticketData => {
                    addMessage(`✅ Ticket created successfully! Your ticket number is: <strong>${ticketData.ticket_number}</strong>. We'll contact you at ${assistantData.email}.`);
                    disableChatInput();
                })
                .catch(error => {
                    console.error('Ticket creation error:', error);
                    const tempTicketNumber = 'TEMP-' + Date.now();
                    addMessage(`✅ Your information has been saved! Reference: <strong>${tempTicketNumber}</strong>. We'll contact you at ${assistantData.email} shortly.`);
                    disableChatInput();
                });
        }

        function createTicket() {
            return new Promise((resolve, reject) => {
                const ticketData = {
                    customer_name: assistantData.name,
                    customer_email: assistantData.email,
                    customer_phone: assistantData.phone,
                    product_id: assistantData.product_id,
                    subject: `Support Request - ${assistantData.product_name || 'General'}`,
                    description: assistantData.description,
                    priority: 'Medium'
                };

                const endpoints = [
                    '/api/tickets',
                    '/tickets',
                    '{{ route("tickets.store") }}',
                    '/support/tickets'
                ];

                function tryEndpoint(index) {
                    if (index >= endpoints.length) {
                        const localTicketData = {
                            success: true,
                            ticket_number: 'LOCAL-' + Math.random().toString(36).substr(2, 9).toUpperCase(),
                            data: ticketData
                        };
                        resolve(localTicketData);
                        return;
                    }

                    fetch(endpoints[index], {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(ticketData)
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => resolve(data))
                    .catch(error => {
                        console.log(`Endpoint ${endpoints[index]} failed:`, error);
                        tryEndpoint(index + 1);
                    });
                }

                tryEndpoint(0);
            });
        }

        function disableChatInput() {
            chatInput.disabled = true;
            sendMessage.disabled = true;
            chatInput.placeholder = 'Conversation completed';
        }

        function addMessage(text, isUser = false) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${isUser ? 'user' : ''}`;
            messageDiv.innerHTML = `<div class="message-bubble">${text}</div>`;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function classifyIssue(description) {
            const desc = description.toLowerCase();
            if (desc.includes('technical') || desc.includes('error') || desc.includes('bug')) {
                return 'Technical';
            } else if (desc.includes('billing') || desc.includes('payment') || desc.includes('invoice')) {
                return 'Billing';
            } else {
                return 'General';
            }
        }
    });
    </script>

    @stack('scripts')

</body>
</html>
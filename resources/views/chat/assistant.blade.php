@extends('layouts.app')

@section('title', 'Virtual Assistant')

@section('content')
<div class="main-content">
    <div class="container" style="max-width: 700px;">
        <h1 style="text-align: center; margin-bottom: 1rem;">Virtual Assistant</h1>
        <p style="text-align: center; color: #666; margin-bottom: 2rem;">
            I'll help you create a support ticket. Let's get started!
        </p>
        
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
            <div id="assistantChat" style="height: 500px; overflow-y: auto; padding: 2rem; background: #f8f9fa;">
                <div class="chat-message">
                    <div class="message-bubble" style="background: white; padding: 0.75rem 1rem; border-radius: 12px; max-width: 70%; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                        👋 Welcome! I'm your virtual assistant. I'll help you create a support ticket. May I have your name?
                    </div>
                </div>
            </div>
            
            <div style="padding: 1rem; border-top: 1px solid #e1e8ed; background: white;">
                <div style="display: flex; gap: 0.5rem;">
                    <input 
                        type="text" 
                        id="assistantInput" 
                        placeholder="Type your answer..." 
                        style="flex: 1; padding: 0.75rem; border: 1px solid #e1e8ed; border-radius: 6px; font-size: 1rem;"
                    >
                    <button id="assistantSend" style="padding: 0.75rem 2rem; background: #05616dff; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                        Send
                    </button>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('support.index') }}" style="color: #666; text-decoration: none;">
                ← Back to Support Home
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .chat-message {
        margin-bottom: 1rem;
        display: flex;
        gap: 0.5rem;
    }

    .chat-message.user {
        flex-direction: row-reverse;
    }

    .chat-message .message-bubble {
        background: white;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        max-width: 70%;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    .chat-message.user .message-bubble {
        background: #05616dff;
        color: white;
    }

    .product-button {
        padding: 0.75rem;
        margin: 0.5rem 0;
        background: white;
        border: 2px solid #05616dff;
        border-radius: 6px;
        cursor: pointer;
        text-align: left;
        width: 100%;
        color: #333;
        font-size: 1rem;
        transition: background 0.2s;
    }

    .product-button:hover {
        background: #f0f4ff;
    }

    #assistantInput:focus {
        outline: none;
        border-color: #05616dff;
    }
</style>
@endpush

@push('scripts')
<script>
    let currentStep = 'collect_name';
    let assistantData = {};
    let products = @json($products);

    const chatContainer = document.getElementById('assistantChat');
    const input = document.getElementById('assistantInput');
    const sendBtn = document.getElementById('assistantSend');

    function addMessage(text, isUser = false, options = null) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chat-message' + (isUser ? ' user' : '');
        
        let content = `<div class="message-bubble">${text}</div>`;
        
        if (options && options.products) {
            content = `<div class="message-bubble">${text}</div>`;
            const productsDiv = document.createElement('div');
            productsDiv.style.cssText = 'margin-top: 1rem; display: grid; gap: 0.5rem;';
            
            options.products.forEach(product => {
                const btn = document.createElement('button');
                btn.className = 'product-button';
                btn.textContent = product.name;
                btn.onclick = () => selectProduct(product.id, product.name);
                productsDiv.appendChild(btn);
            });
            
            messageDiv.innerHTML = content;
            messageDiv.appendChild(productsDiv);
        } else {
            messageDiv.innerHTML = content;
        }
        
        chatContainer.appendChild(messageDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function processStep(userInput) {
        addMessage(userInput, true);
        
        fetch('{{ route("assistant.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                step: currentStep,
                data: { ...assistantData, input: userInput }
            })
        })
        .then(response => response.json())
        .then(data => {
            currentStep = data.next_step;
            
            if (data.next_step === 'route_ticket') {
                createTicket();
            } else {
                setTimeout(() => {
                    addMessage(data.message, false, data);
                }, 500);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            addMessage('Sorry, something went wrong. Please try again.', false);
        });
    }

    function selectProduct(productId, productName) {
        assistantData.product_id = productId;
        assistantData.product_name = productName;
        addMessage(productName, true);
        processStep(productName);
    }

    function createTicket() {
        addMessage('Creating your support ticket...', false);
        
        fetch('{{ route("tickets.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                customer_name: assistantData.name,
                customer_email: assistantData.email,
                customer_phone: assistantData.phone || null,
                product_id: assistantData.product_id,
                subject: `Support Request - ${assistantData.product_name}`,
                description: assistantData.description,
                priority: 'Medium',
                assistant_data: assistantData
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                setTimeout(() => {
                    addMessage(`✅ Success! Your ticket number is: <strong>${data.ticket_number}</strong>.<br><br>An agent will contact you shortly at ${assistantData.email}.<br><br>You can check your ticket status using the ticket number above.`, false);
                    input.disabled = true;
                    sendBtn.disabled = true;
                    input.placeholder = 'Ticket created successfully!';
                }, 500);
            } else {
                addMessage('❌ Sorry, there was an error creating your ticket. Please try again or contact us directly.', false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            addMessage('❌ Sorry, there was an error. Please try again or contact us directly.', false);
        });
    }

    sendBtn.addEventListener('click', () => {
        const userInput = input.value.trim();
        if (!userInput) return;
        
        if (currentStep === 'collect_name') {
            assistantData.name = userInput;
        } else if (currentStep === 'collect_email') {
            assistantData.email = userInput;
        } else if (currentStep === 'collect_phone') {
            assistantData.phone = userInput;
        } else if (currentStep === 'describe_issue') {
            assistantData.description = userInput;
            assistantData.issue_type = userInput.toLowerCase().includes('technical') ? 'technical' : 
                                       userInput.toLowerCase().includes('consult') ? 'consultation' : 'general';
        }
        
        processStep(userInput);
        input.value = '';
    });

    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendBtn.click();
        }
    });
</script>
@endpush
@endsection
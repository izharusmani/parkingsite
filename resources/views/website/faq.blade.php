@extends('website.layout.app', ['activePage' => 'faq'])
@section('content')
<div class="container">
    <style>
        .faq-container {
            /* max-width: 1000px; */
            /* margin: 0 auto; */
            /* padding: 40px 20px; */
        }

        /* Header Section */
        .faq-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .faq-header h1 {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .faq-header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }

        .faq-header p {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Search Bar */
        .searchcontainer {
            /* max-width: 600px; */
            margin: 0 auto 50px;
            position: relative;
        }

        .search-box {
            display: flex;
            background: white;
            border-radius: 50px;
            padding: 12px 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            box-shadow: 0 8px 25px rgba(74, 144, 226, 0.15);
            transform: translateY(-2px);
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 16px;
            padding: 8px 0;
            background: transparent;
        }

        .search-box button {
            background: var(--secondary);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-box button:hover {
            background: var(--primary);
        }

        /* FAQ Categories */
        .faq-categories {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 50px;
        }

        .category-btn {
            padding: 12px 25px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 30px;
            font-weight: 600;
            color: var(--gray);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .category-btn:hover {
            border-color: var(--secondary);
            color: var(--secondary);
            transform: translateY(-2px);
        }

        .category-btn.active {
            background: var(--secondary);
            border-color: var(--secondary);
            color: white;
        }

        /* FAQ Accordion */
        .faq-accordion {
            /* max-width: 800px; */
            /* margin: 0 auto; */
        }

        .faq-item {
            background: white;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 18px;
            color: var(--primary);
            transition: background 0.3s;
        }

        .faq-question:hover {
            background: var(--light-blue);
        }

        .faq-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light-blue);
            border-radius: 50%;
            color: var(--secondary);
            transition: all 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
            background: var(--secondary);
            color: white;
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
            color: var(--gray);
            line-height: 1.7;
        }

        .faq-item.active .faq-answer {
            padding: 0 30px 30px;
            max-height: 500px;
        }

        /* Contact Section */
        .contact-section {
            background: white;
            border-radius: 16px;
            padding: 40px;
            margin-top: 60px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .contact-section h2 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 2rem;
        }

        .contact-section p {
            color: var(--gray);
            margin-bottom: 25px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .contact-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 58, 95, 0.2);
        }

        /* Stats Section */
        .stats-section {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 60px 0;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 10px;
        }

        .stat-label {
            color: var(--gray);
            font-weight: 500;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .faq-item {
            animation: fadeIn 0.5s ease forwards;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .faq-header h1 {
                font-size: 2.5rem;
            }

            .faq-question {
                padding: 20px;
                font-size: 16px;
            }

            .faq-answer {
                padding: 0 20px;
            }

            .faq-item.active .faq-answer {
                padding: 0 20px 20px;
            }

            .contact-section {
                padding: 30px 20px;
            }

            .stats-section {
                gap: 20px;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .faq-header h1 {
                font-size: 2rem;
            }

            .faq-categories {
                gap: 10px;
            }

            .category-btn {
                padding: 10px 15px;
                font-size: 14px;
            }

            .search-box {
                padding: 10px 15px;
            }
        }
    </style>

    <div class="content_section" style="padding: 60px 0;">

        <div class="faq-container">
        <!-- Header -->
        <div class="faq-header">
            <h1>Frequently Asked Questions</h1>
            <p>Find quick answers to common questions about our parking services and solutions</p>
        </div>

        <!-- Search Bar -->
        <div class="searchcontainer">
            <div class="search-box">
                <input type="text" placeholder="Search for questions or keywords...">
                <button type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- Categories -->
        <div class="faq-categories">
            <button class="category-btn active" data-category="all">
                <i class="fas fa-th-large"></i> All Questions
            </button>
            <button class="category-btn" data-category="booking">
                <i class="fas fa-calendar-check"></i> Booking
            </button>
            <button class="category-btn" data-category="payment">
                <i class="fas fa-credit-card"></i> Payment
            </button>
            <button class="category-btn" data-category="parking">
                <i class="fas fa-parking"></i> Parking
            </button>
            <button class="category-btn" data-category="account">
                <i class="fas fa-user"></i> Account
            </button>
        </div>

        <!-- Stats -->
        <div class="stats-section">
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Questions Answered</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Support Available</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>

        <!-- FAQ Accordion -->
        <div class="faq-accordion">
            <!-- Booking Questions -->
            <div class="faq-item active" data-category="booking">
                <div class="faq-question">
                    <span>How do I book a parking space in advance?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>You can book a parking space in advance through our website or mobile app. Simply enter your destination, select your dates and times, choose from available parking spaces, and complete your reservation with a few clicks. You'll receive a confirmation email with all the details.</p>
                </div>
            </div>

            <div class="faq-item" data-category="booking">
                <div class="faq-question">
                    <span>Can I modify or cancel my booking?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>Yes, you can modify or cancel your booking up to 2 hours before your scheduled parking time. Simply go to "My Bookings" in your account, select the booking you want to change, and follow the prompts. Cancellations made within the free cancellation period will receive a full refund.</p>
                </div>
            </div>

            <!-- Payment Questions -->
            <div class="faq-item" data-category="payment">
                <div class="faq-question">
                    <span>What payment methods do you accept?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>We accept all major credit cards (Visa, MasterCard, American Express), debit cards, digital wallets (Apple Pay, Google Pay), and in some locations, PayPal. All payments are processed securely through encrypted channels to protect your financial information.</p>
                </div>
            </div>

            <div class="faq-item" data-category="payment">
                <div class="faq-question">
                    <span>Is my payment information secure?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>Absolutely. We use industry-standard SSL encryption to protect all your personal and payment information. We are PCI DSS compliant and never store your complete payment details on our servers. Your security is our top priority.</p>
                </div>
            </div>

            <!-- Parking Questions -->
            <div class="faq-item" data-category="parking">
                <div class="faq-question">
                    <span>What happens if the parking space is occupied when I arrive?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>In the rare event that your reserved space is occupied, please contact our 24/7 customer support immediately. We will either find you an alternative parking space nearby or provide a full refund. Our support team can be reached at the number provided in your booking confirmation.</p>
                </div>
            </div>

            <div class="faq-item" data-category="parking">
                <div class="faq-question">
                    <span>Are the parking facilities secure and monitored?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>Yes, all our partner parking facilities implement security measures including CCTV surveillance, well-lit areas, and in many cases, 24/7 security personnel. Specific security features for each location are listed in the parking space details when you make your booking.</p>
                </div>
            </div>

            <!-- Account Questions -->
            <div class="faq-item" data-category="account">
                <div class="faq-question">
                    <span>How do I reset my password?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>To reset your password, click on the "Forgot Password" link on the login page. Enter your email address, and we'll send you a password reset link. If you don't receive the email within a few minutes, please check your spam folder or contact our support team.</p>
                </div>
            </div>

            <div class="faq-item" data-category="account">
                <div class="faq-question">
                    <span>Can I have multiple vehicles in my account?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>Yes, you can add multiple vehicles to your account. Go to "My Profile" and then "My Vehicles" to add, edit, or remove vehicles. This makes booking faster as you can select your preferred vehicle when making a reservation.</p>
                </div>
            </div>

            <!-- Additional Questions -->
            <div class="faq-item" data-category="booking">
                <div class="faq-question">
                    <span>What is your late arrival policy?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>We understand that travel plans can change. If you're running late, your parking space will be held for up to 1 hour past your scheduled arrival time. If you anticipate being more than 1 hour late, please contact us to make arrangements. Extended delays may result in the space being released to other customers.</p>
                </div>
            </div>

            <div class="faq-item" data-category="payment">
                <div class="faq-question">
                    <span>Do you offer any discounts or loyalty programs?</span>
                    <div class="faq-icon">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <div class="faq-answer">
                    <p>Yes! We offer a loyalty program where you earn points for every booking that can be redeemed for discounts on future parking. We also have corporate accounts with special rates for businesses, and occasional promotional discounts for first-time users and during holiday seasons.</p>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="contact-section">
            <h2>Still Have Questions?</h2>
            <p>Can't find the answer you're looking for? Our support team is here to help you with any questions or concerns.</p>
            <button class="contact-btn">
                <i class="fas fa-headset"></i>
                Contact Support
            </button>
        </div>
    </div>




        <!-- <h5 class="font-poppins font-semibold text-[#404F65] text-2xl mb-10">{{__('FAQ')}}</h5>
        <div id="accordion-flush" data-accordion="collapse" data-active-classes="bg-white dark:bg-gray-900 text-gray-900 dark:text-white" data-inactive-classes="text-gray-500 dark:text-gray-400">
            @foreach($faq as $item)
            <div class="bg-white rounded-[8px] shadow p-4 mb-5">
                <h2 id="accordion-color-heading-{{$item->id}}">
                    <button type="button" class="flex items-center justify-between w-full font-medium text-left" data-accordion-target="#accordion-color-body-{{$item->id}}" aria-expanded="false" aria-controls="accordion-color-body-{{$item->id}}">
                        <span class="font-poppins font-medium text-[#404F65] text-xl">{{$item->question}}</span>
                        <svg data-accordion-icon class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </h2>
                <div id="accordion-color-body-{{$item->id}}" class="hidden mt-5" aria-labelledby="accordion-color-heading-{{$item->id}}">
                    <div>
                        <p class="font-poppins font-normal text-gray text-lg">{{$item->answer}}</p>                   
                    </div>
                </div>
            </div>
            @endforeach
        </div> -->
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // FAQ Accordion Functionality
        const faqQuestions = document.querySelectorAll('.faq-question');
        
        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                const faqItem = this.parentElement;
                
                // Close all other items
                document.querySelectorAll('.faq-item').forEach(item => {
                    if (item !== faqItem) {
                        item.classList.remove('active');
                    }
                });
                
                // Toggle current item
                faqItem.classList.toggle('active');
            });
        });

        // Category Filter Functionality
        const categoryButtons = document.querySelectorAll('.category-btn');
        
        categoryButtons.forEach(button => {
            button.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                
                // Update active button
                categoryButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Filter FAQ items
                const faqItems = document.querySelectorAll('.faq-item');
                
                faqItems.forEach(item => {
                    if (category === 'all' || item.getAttribute('data-category') === category) {
                        item.style.display = 'block';
                        // Add animation
                        item.style.animation = 'fadeIn 0.5s ease forwards';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Search Functionality
        const searchInput = document.querySelector('.search-box input');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer p').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.5s ease forwards';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Contact Button
        const contactBtn = document.querySelector('.contact-btn');
        contactBtn.addEventListener('click', function() {
            alert('Thank you for your interest! Our support team would be happy to assist you. Please call us at 1-800-PARKING or email support@parkease.com');
        });
    });
</script>
@endsection
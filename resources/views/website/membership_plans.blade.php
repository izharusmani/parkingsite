@extends('website.layout.app', ['activePage' => 'membership-plans'])

@section('content')
<div class="flex flex-col flex-auto bg-gradient-to-r from-gradient-bg1 to-gradient-bg2 min-h-screen pt-10 pb-20">

    <div class="container mx-auto px-4">
        <h1 class="heading_plan_subbsc text-4xl font-bold text-dark-gray mb-4 text-center">Choose Your Membership Plan</h1>

        <!-- Intro Content -->
        <h2 class="text-xl text-gray-600 text-center mb-8 px-4 max-w-3xl mx-auto">
            FYGroup offers three simple and flexible membership plans to suit your parking needs. Whether you're an individual user or a corporate client, our plans are designed to provide convenience, value, and premium service. Choose from our Free, Core, or Corporate subscription options — available with both monthly and annual billing.
        </h2>

        <!-- Filters -->
        <div class="flex flex-wrap justify-center gap-4 mb-10">
            <select id="parking_space_id" class="w-64 h-12 border border-gray-300 rounded-lg px-4">
                <option value="">Select Parking Space</option>
                @foreach ($parkingSpaces as $space)
                    <option value="{{ $space->id }}">{{ $space->title }}</option>
                @endforeach
            </select>

            <select id="vehicle_type_id" class="w-64 h-12 border border-gray-300 rounded-lg px-4">
                <option value="">Select Vehicle Type</option>
                @foreach ($vehicleTypes as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->title }}</option>
                @endforeach
            </select>
        </div>

        <!-- Plans Container -->
        <div id="plansContainer" class="plan_wrapper">
            <!-- Plans will be injected here -->
        </div>
    </div>

</div>
<div id="modal-backdrop" class="bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-40 hidden"></div>
@endsection
<script>
    const isUserLoggedIn = {{ Auth::guard('appuser')->check() ? 'true' : 'false' }};
    document.addEventListener('DOMContentLoaded', function () {
        const parkingSelect = document.getElementById('parking_space_id');
        const vehicleSelect = document.getElementById('vehicle_type_id');

        function loadPlans() {
            let parkingSpaceId = parkingSelect.value;
            let vehicleTypeId = vehicleSelect.value;

            fetch("/get-membership-plans", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    parking_space_id: parkingSpaceId,
                    vehicle_type_id: vehicleTypeId
                })
            })
            .then(response => response.json())
            .then(plans => {
                let html = '';
                if (plans.length > 0) {
                    plans.forEach(plan => {
                        const features = plan.features ? plan.features.split('\n') : [];

                        // Build query string for summary page
                        const queryParams = new URLSearchParams({
                            plan_id: plan.id,
                            plan_type_id: plan.plan_type_id,
                            plan_type: plan.plan_type,
                            price: plan.price,
                            duration: plan.duration,
                            vehicle_type_id: plan.vehicle_type_id,
                            vehicle_type: plan.vehicle_type,
                            parking_space_id: plan.parking_space_id,
                            parking_space: plan.parking_space
                        }).toString();

                        // Create the choose button HTML based on login status
                        let chooseButtonHtml = '';
                        if (isUserLoggedIn) {
                            chooseButtonHtml = `
                                <a href="/membership-summary?${queryParams}" class="plan_choose_button">
                                    Choose Plan
                                </a>
                            `;
                        } else {
                            chooseButtonHtml = `
                                <button class="open-signin-modal plan_choose_button" type="button">
                                    Choose Plan
                                </button>
                            `;
                        }

                        html += `
                            <div class="plan_item p-6 border hover:shadow-xl transition">
                                <h3 class="plan_type_member">${plan.plan_type}</h3>
                                <p class="plan_price_member">₹${parseFloat(plan.price).toFixed(2)}</p>
                                <ul class="plan_info">
                                    <li>${plan.duration ? plan.duration + ' Days' : 'Custom Duration'} </li>
                                    <li>${plan.vehicle_type }</li> 
                                    <li>${plan.parking_space}</li>
                                </ul>

                                ${features.length ? `
                                    <ul class="text-left text-gray-600 text-sm mb-4 list-disc list-inside">
                                        ${features.map(f => `<li>${f}</li>`).join('')}
                                    </ul>
                                ` : ''}
                            
                                ${chooseButtonHtml}
                            </div>
                        `;
                    });
                } else {
                    html = `<p class="col-span-3 text-center text-red-600">No membership plans found for selected options.</p>`;
                }
                document.getElementById('plansContainer').innerHTML = html;
            })
            .catch(error => {
                console.error("Error loading plans:", error);
                document.getElementById('plansContainer').innerHTML = `<p class="col-span-3 text-center text-red-600">Something went wrong while loading plans.</p>`;
            });
        }

        parkingSelect.addEventListener('change', loadPlans);
        vehicleSelect.addEventListener('change', loadPlans);

        // Load all plans on page load
        loadPlans();
    });

</script>
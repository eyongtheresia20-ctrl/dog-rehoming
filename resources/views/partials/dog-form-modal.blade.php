{{-- Unified Add / Modify Dog Modal (6-Section Form, Country + Cover Photo Picker + 1-5 Photos & Video) --}}
<div id="dog-form-modal" onclick="if (event.target === this) closeDogFormModal()" class="hidden fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
    <div id="dog-form-scroll" tabindex="-1" class="bg-[#fbfaf8] rounded-3xl max-w-3xl w-full max-h-[92vh] overflow-y-auto shadow-2xl border border-stone-200/80 relative outline-none">
        <div class="sticky top-0 z-10 bg-white/95 backdrop-blur-md border-b border-stone-200/80 px-6 sm:px-8 py-5 flex items-center justify-between gap-4 rounded-t-3xl">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-[#f3ddd1]/75 text-[#b4533c] flex items-center justify-center text-lg font-black shrink-0">
                    🐾
                </div>
                <div class="min-w-0">
                    <h3 id="dog-form-title" class="text-xl sm:text-2xl font-black text-zinc-900 tracking-tight truncate">Add a New Dog</h3>
                    <p id="dog-form-subtitle" class="text-xs text-zinc-500 mt-0.5 truncate">Complete the details below to publish a companion for adoption.</p>
                </div>
            </div>
            <button type="button"
                    onclick="closeDogFormModal()"
                    class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 text-xl font-bold flex items-center justify-center transition shrink-0"
                    aria-label="Close form">
                &times;
            </button>
        </div>

        <form id="dog-form" method="POST" action="{{ $storeUrl }}" enctype="multipart/form-data" autocomplete="off" onsubmit="submitDogFormAjax(event)" class="p-5 sm:p-8 space-y-6">
            @csrf
            <input type="hidden" name="_method" id="dog-form-method" value="POST">
            <input type="hidden" name="main_photo_index" id="dog-form-main-photo-index" value="0">
            <div id="dog-form-errors" class="hidden p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-bold"></div>

            <!-- 1. Basic Information -->
            <div class="rounded-2xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#b4533c] text-white text-[11px] font-black flex items-center justify-center">1</span>
                        <h4 class="text-sm font-black text-zinc-900">Basic Information</h4>
                    </div>
                    <span class="text-[11px] font-medium text-zinc-400"><span class="text-red-500">*</span> Required</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="dog-form-name" class="block text-xs font-bold text-zinc-700 mb-1.5">Dog's Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="dog-form-name" required autocomplete="off" data-lpignore="true" data-form-type="other" placeholder="e.g. Bella"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                    </div>

                    <div>
                        <label for="dog-form-breed" class="block text-xs font-bold text-zinc-700 mb-1.5">Breed <span class="text-red-500">*</span></label>
                        <input type="text" name="breed" id="dog-form-breed" list="dog-breed-options" required placeholder="Select or type breed"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                        <datalist id="dog-breed-options">
                            <option value="Golden Retriever">
                            <option value="Goldendoodle">
                            <option value="Labrador Retriever">
                            <option value="German Shepherd">
                            <option value="French Bulldog">
                            <option value="Border Collie Mix">
                            <option value="Australian Shepherd">
                            <option value="Boxer">
                            <option value="Poodle">
                            <option value="Rottweiler">
                            <option value="Beagle">
                            <option value="Cavalier King Charles">
                            <option value="Local Mixed Breed">
                        </datalist>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-zinc-700 mb-1.5">Gender <span class="text-red-500">*</span></span>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="gender" id="dog-form-gender-male" value="Male" checked class="peer sr-only">
                                <span class="block text-center text-xs font-bold py-2.5 px-3 rounded-xl border border-stone-200 bg-stone-50/70 text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">
                                    Male
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="gender" id="dog-form-gender-female" value="Female" class="peer sr-only">
                                <span class="block text-center text-xs font-bold py-2.5 px-3 rounded-xl border border-stone-200 bg-stone-50/70 text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">
                                    Female
                                </span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="dog-form-dob" class="block text-xs font-bold text-zinc-700 mb-1.5">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="dog-form-dob" max="{{ now()->toDateString() }}"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-zinc-700 mb-1.5">Size</span>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="size" id="dog-form-size-small" value="Small" class="peer sr-only">
                                <span class="block text-center text-xs font-bold py-2.5 px-2 rounded-xl border border-stone-200 bg-stone-50/70 text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">
                                    Small
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="size" id="dog-form-size-medium" value="Medium" checked class="peer sr-only">
                                <span class="block text-center text-xs font-bold py-2.5 px-2 rounded-xl border border-stone-200 bg-stone-50/70 text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">
                                    Medium
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="size" id="dog-form-size-large" value="Large" class="peer sr-only">
                                <span class="block text-center text-xs font-bold py-2.5 px-2 rounded-xl border border-stone-200 bg-stone-50/70 text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">
                                    Large
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="dog-form-color" class="block text-xs font-bold text-zinc-700 mb-1.5">Color</label>
                            <input type="text" name="color" id="dog-form-color" placeholder="e.g. Golden"
                                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                        </div>
                        <div>
                            <label for="dog-form-weight" class="block text-xs font-bold text-zinc-700 mb-1.5">Weight (kg)</label>
                            <input type="text" name="weight" id="dog-form-weight" placeholder="e.g. 18"
                                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Dog's Description -->
            <div class="rounded-2xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#b4533c] text-white text-[11px] font-black flex items-center justify-center">2</span>
                        <h4 class="text-sm font-black text-zinc-900">About This Dog <span class="text-red-500">*</span></h4>
                    </div>
                    <span class="text-[11px] text-zinc-400">Temperament &amp; lifestyle</span>
                </div>
                <textarea name="description" id="dog-form-description" rows="3" required
                          placeholder="Share personality traits, energy level, how they do with children/other pets, and ideal home environment..."
                          class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition"></textarea>
            </div>

            <!-- 3. Health Information -->
            <div class="rounded-2xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#b4533c] text-white text-[11px] font-black flex items-center justify-center">3</span>
                        <h4 class="text-sm font-black text-zinc-900">Health &amp; Medical Status</h4>
                    </div>
                    <span class="text-[11px] text-zinc-400">Helps adopters prepare</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="bg-stone-50/80 rounded-xl border border-stone-200/80 p-3">
                        <span class="block text-[11px] font-bold text-zinc-700 mb-2">Vaccinated?</span>
                        <div class="grid grid-cols-2 gap-1.5 text-xs font-bold">
                            <label class="cursor-pointer">
                                <input type="radio" name="vaccinated" id="dog-form-vaccinated-yes" value="1" checked class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="vaccinated" id="dog-form-vaccinated-no" value="0" class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-stone-50/80 rounded-xl border border-stone-200/80 p-3">
                        <span class="block text-[11px] font-bold text-zinc-700 mb-2">Dewormed?</span>
                        <div class="grid grid-cols-2 gap-1.5 text-xs font-bold">
                            <label class="cursor-pointer">
                                <input type="radio" name="dewormed" id="dog-form-dewormed-yes" value="1" checked class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="dewormed" id="dog-form-dewormed-no" value="0" class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-stone-50/80 rounded-xl border border-stone-200/80 p-3">
                        <span class="block text-[11px] font-bold text-zinc-700 mb-2">Neutered / Spayed?</span>
                        <div class="grid grid-cols-2 gap-1.5 text-xs font-bold">
                            <label class="cursor-pointer">
                                <input type="radio" name="neutered" id="dog-form-neutered-yes" value="1" class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="neutered" id="dog-form-neutered-no" value="0" checked class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-stone-50/80 rounded-xl border border-stone-200/80 p-3">
                        <span class="block text-[11px] font-bold text-zinc-700 mb-2">Microchipped?</span>
                        <div class="grid grid-cols-2 gap-1.5 text-xs font-bold">
                            <label class="cursor-pointer">
                                <input type="radio" name="microchipped" id="dog-form-microchipped-yes" value="1" checked class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="microchipped" id="dog-form-microchipped-no" value="0" class="peer sr-only">
                                <span class="block text-center py-1.5 rounded-lg border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="dog-form-medical" class="block text-xs font-bold text-zinc-700 mb-1.5">Medical Notes or Special Care</label>
                    <textarea name="medical_conditions" id="dog-form-medical" rows="2"
                              placeholder="Any allergies, dietary needs, or ongoing vet care..."
                              class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition"></textarea>
                </div>
            </div>

            <!-- 4. Location Information -->
            <div class="rounded-2xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#b4533c] text-white text-[11px] font-black flex items-center justify-center">4</span>
                        <h4 class="text-sm font-black text-zinc-900">Location Information</h4>
                    </div>
                    <span class="text-[11px] text-zinc-400">Used to pin dog on live map</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="dog-form-country" class="block text-xs font-bold text-zinc-700 mb-1.5">Country <span class="text-red-500">*</span></label>
                        <select name="country" id="dog-form-country" required
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                            <option value="">Select a country...</option>
                            @foreach ([
                                'Afghanistan', 'Albania', 'Algeria', 'Andorra', 'Angola', 'Antigua and Barbuda', 'Argentina', 'Armenia', 'Australia', 'Austria', 'Azerbaijan',
                                'Bahamas', 'Bahrain', 'Bangladesh', 'Barbados', 'Belarus', 'Belgium', 'Belize', 'Benin', 'Bhutan', 'Bolivia', 'Bosnia and Herzegovina', 'Botswana', 'Brazil', 'Brunei', 'Bulgaria', 'Burkina Faso', 'Burundi',
                                'Cabo Verde', 'Cambodia', 'Cameroon', 'Canada', 'Central African Republic', 'Chad', 'Chile', 'China', 'Colombia', 'Comoros', 'Congo (Brazzaville)', 'Congo (Kinshasa)', 'Costa Rica', "Cote d'Ivoire", 'Croatia', 'Cuba', 'Cyprus', 'Czech Republic',
                                'Denmark', 'Djibouti', 'Dominica', 'Dominican Republic',
                                'Ecuador', 'Egypt', 'El Salvador', 'Equatorial Guinea', 'Eritrea', 'Estonia', 'Eswatini', 'Ethiopia',
                                'Fiji', 'Finland', 'France',
                                'Gabon', 'Gambia', 'Georgia', 'Germany', 'Ghana', 'Greece', 'Grenada', 'Guatemala', 'Guinea', 'Guinea-Bissau', 'Guyana',
                                'Haiti', 'Honduras', 'Hungary',
                                'Iceland', 'India', 'Indonesia', 'Iran', 'Iraq', 'Ireland', 'Israel', 'Italy',
                                'Jamaica', 'Japan', 'Jordan',
                                'Kazakhstan', 'Kenya', 'Kiribati', 'Kuwait', 'Kyrgyzstan',
                                'Laos', 'Latvia', 'Lebanon', 'Lesotho', 'Liberia', 'Libya', 'Liechtenstein', 'Lithuania', 'Luxembourg',
                                'Madagascar', 'Malawi', 'Malaysia', 'Maldives', 'Mali', 'Malta', 'Marshall Islands', 'Mauritania', 'Mauritius', 'Mexico', 'Micronesia', 'Moldova', 'Monaco', 'Mongolia', 'Montenegro', 'Morocco', 'Mozambique', 'Myanmar',
                                'Namibia', 'Nauru', 'Nepal', 'Netherlands', 'New Zealand', 'Nicaragua', 'Niger', 'Nigeria', 'North Korea', 'North Macedonia', 'Norway',
                                'Oman',
                                'Pakistan', 'Palau', 'Palestine', 'Panama', 'Papua New Guinea', 'Paraguay', 'Peru', 'Philippines', 'Poland', 'Portugal',
                                'Qatar',
                                'Romania', 'Russia', 'Rwanda',
                                'Saint Kitts and Nevis', 'Saint Lucia', 'Saint Vincent and the Grenadines', 'Samoa', 'San Marino', 'Sao Tome and Principe', 'Saudi Arabia', 'Senegal', 'Serbia', 'Seychelles', 'Sierra Leone', 'Singapore', 'Slovakia', 'Slovenia', 'Solomon Islands', 'Somalia', 'South Africa', 'South Korea', 'South Sudan', 'Spain', 'Sri Lanka', 'Sudan', 'Suriname', 'Sweden', 'Switzerland', 'Syria',
                                'Taiwan', 'Tajikistan', 'Tanzania', 'Thailand', 'Timor-Leste', 'Togo', 'Tonga', 'Trinidad and Tobago', 'Tunisia', 'Turkey', 'Turkmenistan', 'Tuvalu',
                                'Uganda', 'Ukraine', 'United Arab Emirates', 'United Kingdom', 'United States', 'Uruguay', 'Uzbekistan',
                                'Vanuatu', 'Vatican City', 'Venezuela', 'Vietnam',
                                'Yemen',
                                'Zambia', 'Zimbabwe',
                            ] as $countryName)
                                <option value="{{ $countryName }}">{{ $countryName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="dog-form-city" class="block text-xs font-bold text-zinc-700 mb-1.5">City <span class="text-red-500">*</span></label>
                        <input type="text" name="city" id="dog-form-city" required autocomplete="off" data-lpignore="true" data-form-type="other" placeholder="e.g. Yaoundé"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="dog-form-address" class="block text-xs font-bold text-zinc-700 mb-1.5">Shelter / Neighborhood / Street</label>
                        <input type="text" name="address" id="dog-form-address" autocomplete="off" data-lpignore="true" data-form-type="other" placeholder="e.g. Simbock Sanctuary, Quarter 4"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                    </div>
                </div>
            </div>

            <!-- 5. Adoption Details -->
            <div class="rounded-2xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-3">
                    <span class="w-6 h-6 rounded-full bg-[#b4533c] text-white text-[11px] font-black flex items-center justify-center">5</span>
                    <h4 class="text-sm font-black text-zinc-900">Adoption Details</h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="dog-form-fee" class="block text-xs font-bold text-zinc-700 mb-1.5">Adoption Fee (USD) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-black text-zinc-500">$</span>
                            <input type="number" name="adoption_fee" id="dog-form-fee" min="0" step="1" required placeholder="250" value="250"
                                   class="w-full text-xs pl-8 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                        </div>
                    </div>
                    <div>
                        <label for="dog-form-status" class="block text-xs font-bold text-zinc-700 mb-1.5">Listing Status</label>
                        <select name="status" id="dog-form-status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                            <option value="available">Available</option>
                            <option value="pending">Pending Match</option>
                            <option value="rehomed">Rehomed</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 6. Dog Photos & Video -->
            <div class="rounded-2xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#b4533c] text-white text-[11px] font-black flex items-center justify-center">6</span>
                        <h4 class="text-sm font-black text-zinc-900">Dog Photos &amp; Video</h4>
                    </div>
                    <span class="text-[11px] text-zinc-400">Up to 5 photos + video</span>
                </div>

                <div>
                    <label for="dog-form-photos" class="block text-xs font-bold text-zinc-700 mb-1.5">Upload Dog Pictures (1 to 5)</label>
                    <label for="dog-form-photos" class="flex flex-col items-center justify-center border-2 border-dashed border-stone-300 hover:border-[#b4533c] rounded-2xl bg-stone-50/70 hover:bg-[#f3ddd1]/30 p-6 text-center cursor-pointer transition">
                        <span class="w-11 h-11 rounded-full bg-[#f3ddd1]/80 text-[#b4533c] flex items-center justify-center text-xl mb-2">📷</span>
                        <span class="text-xs font-extrabold text-zinc-900">Click to select 1–5 dog photos</span>
                        <span class="text-[11px] text-zinc-500 mt-1">JPG, PNG, or WEBP. Automatically optimized for fast upload.</span>
                        <input type="file" name="photos[]" id="dog-form-photos" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               onchange="previewSelectedDogPhotos(this)" class="hidden">
                    </label>
                    <p id="dog-photos-error" class="hidden text-[11px] font-bold text-red-600 mt-1.5"></p>
                    <p id="dog-photos-cover-hint" class="hidden text-[11px] font-semibold text-[#b4533c] mt-2.5">
                        ★ Click any photo below to choose which image appears first on cards.
                    </p>
                    <div id="dog-photos-preview" class="grid grid-cols-5 gap-2.5 mt-2"></div>
                    <input type="hidden" name="image" id="dog-form-image" value="/images/auth-dog-side.jpg">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-stone-100">
                    <div>
                        <label for="dog-form-video-url" class="block text-xs font-bold text-zinc-700 mb-1.5">Video Link (YouTube, Shorts, Vimeo, MP4)</label>
                        <input type="text" name="video_url" id="dog-form-video-url" placeholder="https://youtube.com/shorts/... or https://..."
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] transition">
                    </div>
                    <div>
                        <label for="dog-form-video-file" class="block text-xs font-bold text-zinc-700 mb-1.5">Or Upload Short Video Clip (optional)</label>
                        <input type="file" name="video_file" id="dog-form-video-file" accept="video/mp4,video/webm,video/quicktime"
                               onchange="prepareSelectedDogVideo(this)"
                               class="w-full text-xs px-3 py-2 rounded-xl border border-stone-200 bg-stone-50/70 file:mr-2.5 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#b4533c] file:text-white cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button"
                        onclick="closeDogFormModal()"
                        class="px-6 py-2.5 rounded-xl text-xs font-bold bg-white border border-stone-300 hover:bg-stone-100 text-zinc-700 transition">
                    Cancel
                </button>
                <button type="submit"
                        id="dog-form-submit"
                        class="px-8 py-2.5 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-md transition">
                    Save Dog
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $parseIniToBytes = static function (string $val): int {
        $val = trim($val);
        if ($val === '') {
            return 0;
        }
        $num = (int) $val;
        $unit = strtolower(substr($val, -1));

        return match ($unit) {
            'g' => $num * 1024 * 1024 * 1024,
            'm' => $num * 1024 * 1024,
            'k' => $num * 1024,
            default => $num,
        };
    };
    $serverPostMaxBytes = $parseIniToBytes((string) ini_get('post_max_size'));
    $serverUploadMaxBytes = $parseIniToBytes((string) ini_get('upload_max_filesize'));
@endphp

<script>
    const dogFormServerPostMaxBytes = @json($serverPostMaxBytes ?: 8388608);
    const dogFormServerUploadMaxBytes = @json($serverUploadMaxBytes ?: 2097152);
    let dogPhotosPendingPromise = null;
    let dogPreparedPhotoDataUrls = [];
    let dogPreviewUrlsState = [];
    let dogSelectedMainPhotoIndex = 0;
    let dogVideoPendingPromise = null;
    let dogPreparedVideoDataUrl = null;

    function closeDogFormModal() {
        document.getElementById('dog-form-modal').classList.add('hidden');
        const scrollEl = document.getElementById('dog-form-scroll');
        if (scrollEl) {
            scrollEl.scrollTop = 0;
        }
    }

    function showDogFormErrors(messages) {
        const box = document.getElementById('dog-form-errors');
        if (!box) {
            return;
        }
        const list = (messages || []).filter(Boolean);
        if (list.length === 0) {
            box.innerHTML = '';
            box.classList.add('hidden');
            return;
        }
        box.innerHTML = `<ul class="list-disc pl-4 space-y-0.5">${list.map(m => `<li>${String(m).replace(/</g, '&lt;')}</li>`).join('')}</ul>`;
        box.classList.remove('hidden');
        const scrollEl = document.getElementById('dog-form-scroll');
        if (scrollEl) {
            scrollEl.scrollTop = 0;
        }
    }

    function encodeDogPhotoDataUrl(file) {
        return new Promise((resolve) => {
            if (!file || !file.type || !file.type.startsWith('image/')) {
                resolve(null);
                return;
            }
            const img = new Image();
            const objUrl = URL.createObjectURL(file);
            const renderDataUrl = (maxDim, quality) => {
                const scale = Math.min(1, maxDim / Math.max(img.width || 1, img.height || 1));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round((img.width || 1) * scale));
                canvas.height = Math.max(1, Math.round((img.height || 1) * scale));
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    return null;
                }
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                return canvas.toDataURL('image/jpeg', quality);
            };

            img.onload = () => {
                URL.revokeObjectURL(objUrl);
                let dataUrl = renderDataUrl(1200, 0.78);
                if (dataUrl && dataUrl.length > 850000) {
                    const smaller = renderDataUrl(900, 0.68);
                    if (smaller) {
                        dataUrl = smaller;
                    }
                }
                resolve(dataUrl);
            };
            img.onerror = () => {
                URL.revokeObjectURL(objUrl);
                const reader = new FileReader();
                reader.onload = () => resolve(typeof reader.result === 'string' ? reader.result : null);
                reader.onerror = () => resolve(null);
                reader.readAsDataURL(file);
            };
            img.src = objUrl;
        });
    }

    function setMainDogCoverPhoto(index) {
        dogSelectedMainPhotoIndex = Number(index || 0);
        const hiddenInput = document.getElementById('dog-form-main-photo-index');
        if (hiddenInput) {
            hiddenInput.value = String(dogSelectedMainPhotoIndex);
        }
        renderPhotoPreviewUrls(dogPreviewUrlsState);
    }

    function renderPhotoPreviewUrls(urls) {
        dogPreviewUrlsState = (urls || []).slice(0, 5);
        if (dogSelectedMainPhotoIndex >= dogPreviewUrlsState.length) {
            dogSelectedMainPhotoIndex = 0;
        }
        const hiddenInput = document.getElementById('dog-form-main-photo-index');
        if (hiddenInput) {
            hiddenInput.value = String(dogSelectedMainPhotoIndex);
        }

        const hint = document.getElementById('dog-photos-cover-hint');
        if (hint) {
            hint.classList.toggle('hidden', dogPreviewUrlsState.length === 0);
        }

        const container = document.getElementById('dog-photos-preview');
        container.innerHTML = '';
        dogPreviewUrlsState.forEach((url, index) => {
            const isCover = index === dogSelectedMainPhotoIndex;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.onclick = () => setMainDogCoverPhoto(index);
            btn.title = 'Click to set as main cover photo';
            btn.className = isCover
                ? 'relative aspect-square rounded-xl overflow-hidden border-2 border-[#b4533c] ring-2 ring-[#b4533c]/30 bg-stone-100 text-left transition cursor-pointer'
                : 'relative aspect-square rounded-xl overflow-hidden border border-stone-200 hover:border-[#b4533c] bg-stone-100 opacity-85 hover:opacity-100 text-left transition cursor-pointer';

            const img = document.createElement('img');
            img.src = url;
            img.alt = `Dog preview ${index + 1}`;
            img.className = 'w-full h-full object-cover';
            btn.appendChild(img);

            if (isCover) {
                const badge = document.createElement('span');
                badge.className = 'absolute bottom-1 left-1 right-1 text-center py-0.5 rounded-md bg-[#b4533c] text-white text-[9px] font-black shadow-xs';
                badge.textContent = '★ Main Cover';
                btn.appendChild(badge);
            } else {
                const badge = document.createElement('span');
                badge.className = 'absolute bottom-1 left-1 px-1.5 py-0.5 rounded bg-black/55 text-white text-[9px] font-bold';
                badge.textContent = 'Set Cover';
                btn.appendChild(badge);
            }
            container.appendChild(btn);
        });
    }

    function previewSelectedDogPhotos(input) {
        const errorEl = document.getElementById('dog-photos-error');
        const files = Array.from(input.files || []);
        if (files.length > 5) {
            errorEl.textContent = 'Please select up to 5 images maximum.';
            errorEl.classList.remove('hidden');
            input.value = '';
            dogSelectedMainPhotoIndex = 0;
            renderPhotoPreviewUrls([]);
            dogPhotosPendingPromise = null;
            dogPreparedPhotoDataUrls = [];
            return;
        }
        errorEl.classList.add('hidden');
        dogSelectedMainPhotoIndex = 0;
        const urls = files.map(file => URL.createObjectURL(file));
        renderPhotoPreviewUrls(urls);

        dogPreparedPhotoDataUrls = [];
        dogPhotosPendingPromise = (async () => {
            if (files.length === 0) {
                return;
            }
            const encoded = await Promise.all(files.map(encodeDogPhotoDataUrl));
            dogPreparedPhotoDataUrls = encoded.filter(Boolean);
        })();
    }

    function prepareSelectedDogVideo(input) {
        const file = input.files && input.files[0] ? input.files[0] : null;
        dogPreparedVideoDataUrl = null;
        if (!file) {
            dogVideoPendingPromise = null;
            return;
        }
        if (file.size <= 4.5 * 1024 * 1024) {
            dogVideoPendingPromise = new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = () => {
                    dogPreparedVideoDataUrl = typeof reader.result === 'string' ? reader.result : null;
                    resolve();
                };
                reader.onerror = () => {
                    dogPreparedVideoDataUrl = null;
                    resolve();
                };
                reader.readAsDataURL(file);
            });
        } else {
            dogVideoPendingPromise = null;
        }
    }

    async function submitDogFormAjax(event) {
        event.preventDefault();
        const form = document.getElementById('dog-form');
        const submitBtn = document.getElementById('dog-form-submit');
        const originalLabel = submitBtn ? submitBtn.textContent : 'Save Dog';
        showDogFormErrors([]);

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';
        }

        try {
            if (dogPhotosPendingPromise) {
                await dogPhotosPendingPromise;
            }
            if (dogVideoPendingPromise) {
                await dogVideoPendingPromise;
            }

            const formData = new FormData(form);
            const videoInput = document.getElementById('dog-form-video-file');
            const selectedVideo = videoInput && videoInput.files ? videoInput.files[0] : null;

            if (dogPreparedPhotoDataUrls.length > 0) {
                const ordered = [...dogPreparedPhotoDataUrls];
                const coverIdx = dogSelectedMainPhotoIndex;
                if (coverIdx > 0 && coverIdx < ordered.length) {
                    const [chosen] = ordered.splice(coverIdx, 1);
                    ordered.unshift(chosen);
                }
                formData.delete('photos[]');
                ordered.forEach((dataUrl) => {
                    formData.append('photo_data_urls[]', dataUrl);
                });
                formData.set('main_photo_index', '0');
            }

            if (dogPreparedVideoDataUrl) {
                formData.delete('video_file');
                formData.set('video_data_url', dogPreparedVideoDataUrl);
            }

            const totalPhotoBytes = dogPreparedPhotoDataUrls.reduce((sum, s) => sum + s.length, 0);
            const videoBytes = dogPreparedVideoDataUrl
                ? dogPreparedVideoDataUrl.length
                : (selectedVideo ? (selectedVideo.size || 0) : 0);
            const totalUploadBytes = totalPhotoBytes + videoBytes;

            if (!dogPreparedVideoDataUrl && selectedVideo && selectedVideo.size > Math.floor(dogFormServerUploadMaxBytes * 0.95)) {
                const limitMb = (dogFormServerUploadMaxBytes / (1024 * 1024)).toFixed(1).replace(/\.0$/, '');
                showDogFormErrors([`Selected video is ${(selectedVideo.size / (1024 * 1024)).toFixed(1)} MB, which exceeds the server upload limit (${limitMb} MB). Paste a YouTube / Shorts link in Video Link instead.`]);
                return;
            }

            if (totalUploadBytes > Math.floor(dogFormServerPostMaxBytes * 0.92)) {
                const limitMb = (dogFormServerPostMaxBytes / (1024 * 1024)).toFixed(1).replace(/\.0$/, '');
                showDogFormErrors([`Total files size (${(totalUploadBytes / (1024 * 1024)).toFixed(1)} MB) exceeds the server POST limit (${limitMb} MB). Please paste a YouTube / Shorts Video Link or choose fewer files.`]);
                return;
            }

            const csrfInput = form.querySelector('input[name="_token"]');
            const csrfVal = csrfInput ? csrfInput.value : '';
            const actionUrl = form.getAttribute('action') || form.action;

            const res = await fetch(actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrfVal ? { 'X-CSRF-TOKEN': csrfVal } : {}),
                },
            });

            const rawText = await res.text();
            let data = {};
            try {
                data = JSON.parse(rawText);
            } catch (_) {
                const jsonStart = rawText.indexOf('{');
                if (jsonStart !== -1) {
                    try {
                        data = JSON.parse(rawText.slice(jsonStart));
                    } catch (__) {
                        data = {};
                    }
                }
            }

            if (!res.ok) {
                const errs = [];
                if (data.errors) {
                    Object.values(data.errors).forEach(arr => {
                        if (Array.isArray(arr)) {
                            arr.forEach(msg => errs.push(msg));
                        }
                    });
                }
                if (errs.length === 0 && data.message) {
                    errs.push(data.message);
                }
                if (errs.length === 0) {
                    errs.push(`Unable to save dog (HTTP ${res.status}). Please check the fields or file sizes and try again.`);
                }
                showDogFormErrors(errs);
                return;
            }

            if (data.dog) {
                if (typeof upsertProviderDogCard === 'function') {
                    upsertProviderDogCard(data.dog);
                } else if (typeof upsertAdminDogCard === 'function') {
                    upsertAdminDogCard(data.dog);
                } else {
                    window.location.reload();
                    return;
                }
            }
            closeDogFormModal();
        } catch (e) {
            showDogFormErrors(['Network error while saving dog. Please try again.']);
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        }
    }

    function openDogFormModal(dogId = null, dogLookup = null) {
        const lookup = dogLookup || (typeof providerDogsById !== 'undefined' ? providerDogsById : (typeof adminDogsById !== 'undefined' ? adminDogsById : {}));
        const form = document.getElementById('dog-form');
        const methodInput = document.getElementById('dog-form-method');
        const title = document.getElementById('dog-form-title');
        const subtitle = document.getElementById('dog-form-subtitle');
        const submitBtn = document.getElementById('dog-form-submit');
        document.getElementById('dog-photos-error').classList.add('hidden');
        showDogFormErrors([]);
        dogPhotosPendingPromise = null;
        dogPreparedPhotoDataUrls = [];
        dogVideoPendingPromise = null;
        dogPreparedVideoDataUrl = null;
        dogSelectedMainPhotoIndex = 0;

        if (dogId && lookup[dogId]) {
            const dog = lookup[dogId];
            form.action = `{{ $updateBaseUrl }}/${dog.id}`;
            methodInput.value = 'PUT';
            title.textContent = `Modify ${dog.name}`;
            subtitle.textContent = 'Update any details, cover photo, location, or video below.';
            submitBtn.textContent = 'Save Changes';

            document.getElementById('dog-form-name').value = dog.name || '';
            document.getElementById('dog-form-breed').value = dog.breed || '';
            document.getElementById('dog-form-dob').value = dog.date_of_birth ? String(dog.date_of_birth).slice(0, 10) : '';
            document.getElementById('dog-form-color').value = dog.color || '';
            document.getElementById('dog-form-weight').value = dog.weight || '';
            document.getElementById('dog-form-description').value = dog.description || '';
            document.getElementById('dog-form-medical').value = dog.medical_conditions || '';
            const countrySelect = document.getElementById('dog-form-country');
            const savedCountry = dog.country || '';
            if (countrySelect) {
                if (savedCountry && !Array.from(countrySelect.options).some(opt => opt.value === savedCountry)) {
                    const customOpt = document.createElement('option');
                    customOpt.value = savedCountry;
                    customOpt.textContent = savedCountry;
                    countrySelect.appendChild(customOpt);
                }
                countrySelect.value = savedCountry;
            }
            document.getElementById('dog-form-city').value = dog.city || '';
            document.getElementById('dog-form-address').value = dog.address || '';
            document.getElementById('dog-form-fee').value = dog.adoption_fee ?? 250;
            document.getElementById('dog-form-status').value = dog.status || 'available';
            document.getElementById('dog-form-image').value = dog.image || '/images/auth-dog-side.jpg';
            document.getElementById('dog-form-video-url').value = dog.video_url || '';
            document.getElementById('dog-form-video-file').value = '';
            document.getElementById('dog-form-photos').value = '';

            const gender = (dog.gender || 'Male').toLowerCase() === 'female' ? 'Female' : 'Male';
            document.getElementById(gender === 'Female' ? 'dog-form-gender-female' : 'dog-form-gender-male').checked = true;

            const size = (dog.size || 'Medium').toLowerCase();
            document.getElementById(
                size === 'small' ? 'dog-form-size-small' : (size === 'large' ? 'dog-form-size-large' : 'dog-form-size-medium')
            ).checked = true;

            document.getElementById(dog.vaccinated ? 'dog-form-vaccinated-yes' : 'dog-form-vaccinated-no').checked = true;
            document.getElementById(dog.dewormed ? 'dog-form-dewormed-yes' : 'dog-form-dewormed-no').checked = true;
            document.getElementById(dog.neutered ? 'dog-form-neutered-yes' : 'dog-form-neutered-no').checked = true;
            document.getElementById(dog.microchipped ? 'dog-form-microchipped-yes' : 'dog-form-microchipped-no').checked = true;

            const existingPhotos = Array.isArray(dog.photos) && dog.photos.length > 0
                ? dog.photos
                : (dog.image ? [dog.image] : []);
            renderPhotoPreviewUrls(existingPhotos);
        } else {
            form.action = `{{ $storeUrl }}`;
            methodInput.value = 'POST';
            title.textContent = 'Add a New Dog';
            subtitle.textContent = 'Complete the details below to publish a companion for adoption.';
            submitBtn.textContent = 'Save Dog';

            form.reset();
            document.getElementById('dog-form-image').value = '/images/auth-dog-side.jpg';
            document.getElementById('dog-form-fee').value = '250';
            document.getElementById('dog-form-status').value = 'available';
            document.getElementById('dog-form-gender-male').checked = true;
            document.getElementById('dog-form-size-medium').checked = true;
            document.getElementById('dog-form-vaccinated-yes').checked = true;
            document.getElementById('dog-form-dewormed-yes').checked = true;
            document.getElementById('dog-form-neutered-no').checked = true;
            document.getElementById('dog-form-microchipped-yes').checked = true;
            renderPhotoPreviewUrls([]);
        }

        const scrollEl = document.getElementById('dog-form-scroll');
        if (scrollEl) {
            scrollEl.scrollTop = 0;
        }
        document.getElementById('dog-form-modal').classList.remove('hidden');
        if (scrollEl) {
            scrollEl.scrollTop = 0;
            scrollEl.focus({ preventScroll: true });
        }
    }
</script>

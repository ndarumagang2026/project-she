@php
    $msd ??= null;
    $categories ??= collect();
    $ghsPictograms ??= \App\Models\MsdsDocument::GHS_PICTOGRAMS;
    $submitLabel ??= 'tps.common.save';
    $cancelUrl ??= route('msds.index');
    $isEdit = $msd !== null;

    $selectedCategoryId = (string) old('waste_category_id', $msd?->waste_category_id ?? '');
    $selectedSignal = (string) old('signal_word', $msd?->signal_word ?? \App\Models\MsdsDocument::SIGNAL_BAHAYA);
    $selectedPictograms = (array) old('ghs_pictograms', $msd?->ghs_pictograms ?? ['GHS05']);
    $isFeaturedChecked = (bool) old('is_featured', $msd?->is_featured ?? false);

    $physical = is_array($msd?->physical_properties) ? $msd->physical_properties : [];
    $firstAid = is_array($msd?->first_aid_measures) ? $msd->first_aid_measures : [];
    $ppe = is_array($msd?->required_ppe) ? $msd->required_ppe : [];
@endphp

<div class="space-y-8">
    <!-- Section 1: Identity & Hazard Classification -->
    <div class="space-y-5">
        <h2 class="border-b border-gray-200 pb-2.5 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
            {{ __('tps.msds.section1Title') }}
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="chemical_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.chemicalName') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="chemical_name"
                    name="chemical_name"
                    value="{{ old('chemical_name', $msd?->chemical_name) }}"
                    required
                    maxlength="200"
                    placeholder="Contoh: Asam Sulfat Pekat (H2SO4 98%)"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('chemical_name')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="synonyms" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.synonyms') }}
                    <span class="text-xs font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
                </label>
                <input
                    type="text"
                    id="synonyms"
                    name="synonyms"
                    value="{{ old('synonyms', $msd?->synonyms) }}"
                    maxlength="255"
                    placeholder="Contoh: Oil of Vitriol / Dihydrogen Sulfate"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('synonyms')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">
            <div>
                <label for="chemical_formula" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.chemicalFormula') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="chemical_formula"
                    name="chemical_formula"
                    value="{{ old('chemical_formula', $msd?->chemical_formula) }}"
                    required
                    maxlength="100"
                    placeholder="H2SO4"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('chemical_formula')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="molecular_weight" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.molecularWeight') }}
                </label>
                <input
                    type="text"
                    id="molecular_weight"
                    name="molecular_weight"
                    value="{{ old('molecular_weight', $msd?->molecular_weight) }}"
                    maxlength="50"
                    placeholder="98,08 g/mol"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>

            <div>
                <label for="cas_number" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.casNumber') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="cas_number"
                    name="cas_number"
                    value="{{ old('cas_number', $msd?->cas_number) }}"
                    required
                    maxlength="50"
                    placeholder="7664-93-9"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('cas_number')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="un_number" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.unNumber') }}
                </label>
                <input
                    type="text"
                    id="un_number"
                    name="un_number"
                    value="{{ old('un_number', $msd?->un_number) }}"
                    maxlength="50"
                    placeholder="UN 1830"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="waste_category_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.wasteCategory') }}
                </label>
                <select
                    id="waste_category_id"
                    name="waste_category_id"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">— {{ __('tps.common.optional') }} —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($selectedCategoryId === (string) $category->id)>
                            {{ $category->waste_code }} — {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('waste_category_id')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="signal_word" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.signalWord') }}<span class="text-error-500">*</span>
                </label>
                <select
                    id="signal_word"
                    name="signal_word"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="{{ \App\Models\MsdsDocument::SIGNAL_BAHAYA }}" @selected($selectedSignal === \App\Models\MsdsDocument::SIGNAL_BAHAYA)>
                        BAHAYA (DANGER)
                    </option>
                    <option value="{{ \App\Models\MsdsDocument::SIGNAL_PERINGATAN }}" @selected($selectedSignal === \App\Models\MsdsDocument::SIGNAL_PERINGATAN)>
                        PERINGATAN (WARNING)
                    </option>
                </select>
                @error('signal_word')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- GHS Pictograms Multi-Select -->
        <div>
            <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.msds.field.ghsPictograms') }}<span class="text-error-500">*</span>
            </span>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($ghsPictograms as $ghsCode => $ghsLabel)
                    <label
                        class="flex cursor-pointer flex-col items-center gap-1.5 rounded-xl border border-gray-200 bg-gray-50/70 p-3 text-center transition hover:border-brand-500 has-checked:border-brand-600 has-checked:bg-brand-50/60 dark:border-gray-800 dark:bg-white/3 dark:has-checked:border-brand-500 dark:has-checked:bg-brand-500/15"
                    >
                        <input
                            type="checkbox"
                            name="ghs_pictograms[]"
                            value="{{ $ghsCode }}"
                            @checked(in_array($ghsCode, $selectedPictograms, true))
                            class="size-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                        />
                        <x-main.msds.ghs-pictogram :code="$ghsCode" size="sm" :show-label="true" />
                    </label>
                @endforeach
            </div>
            @error('ghs_pictograms')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="hazard_statements" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.msds.field.hazardStatements') }}<span class="text-error-500">*</span>
            </label>
            <textarea
                id="hazard_statements"
                name="hazard_statements"
                rows="2"
                required
                placeholder="Contoh: H314: Menyebabkan kulit terbakar parah dan kerusakan mata berat. H330: Fatal jika terhirup."
                class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >{{ old('hazard_statements', $msd?->hazard_statements) }}</textarea>
            @error('hazard_statements')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Section 2: Composition & Physical/Chemical Properties -->
    <div class="space-y-5">
        <h2 class="border-b border-gray-200 pb-2.5 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
            {{ __('tps.msds.section2Title') }}
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="composition" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.composition') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="composition"
                    name="composition"
                    value="{{ old('composition', $msd?->composition) }}"
                    required
                    maxlength="255"
                    placeholder="Contoh: Asam Sulfat (H2SO4) 95% - 98%"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('composition')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="physical_form_color" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.formColor') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="physical_form_color"
                    name="physical_properties[form_color]"
                    value="{{ old('physical_properties.form_color', $physical['form_color'] ?? '') }}"
                    required
                    placeholder="Contoh: Cairan kental berminyak, tidak berwarna"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('physical_properties.form_color')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="physical_odor" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.odor') }}
                </label>
                <input
                    type="text"
                    id="physical_odor"
                    name="physical_properties[odor]"
                    value="{{ old('physical_properties.odor', $physical['odor'] ?? '') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>

            <div>
                <label for="physical_ph" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.ph') }}
                </label>
                <input
                    type="text"
                    id="physical_ph"
                    name="physical_properties[ph]"
                    value="{{ old('physical_properties.ph', $physical['ph'] ?? '') }}"
                    placeholder="Contoh: < 1,0"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>

            <div>
                <label for="physical_specific_gravity" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.specificGravity') }}
                </label>
                <input
                    type="text"
                    id="physical_specific_gravity"
                    name="physical_properties[specific_gravity]"
                    value="{{ old('physical_properties.specific_gravity', $physical['specific_gravity'] ?? '') }}"
                    placeholder="Contoh: 1,84 g/cm³"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
                <label for="physical_boiling_point" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.boilingPoint') }}
                </label>
                <input
                    type="text"
                    id="physical_boiling_point"
                    name="physical_properties[boiling_point]"
                    value="{{ old('physical_properties.boiling_point', $physical['boiling_point'] ?? '') }}"
                    placeholder="337 °C"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>

            <div>
                <label for="physical_melting_point" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.meltingPoint') }}
                </label>
                <input
                    type="text"
                    id="physical_melting_point"
                    name="physical_properties[melting_point]"
                    value="{{ old('physical_properties.melting_point', $physical['melting_point'] ?? '') }}"
                    placeholder="10 °C"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>

            <div>
                <label for="physical_solubility" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.solubility') }}
                </label>
                <input
                    type="text"
                    id="physical_solubility"
                    name="physical_properties[solubility]"
                    value="{{ old('physical_properties.solubility', $physical['solubility'] ?? '') }}"
                    placeholder="Larut sempurna (Eksotermis)"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>
        </div>
    </div>

    <!-- Section 3: First Aid Measures (P3K) -->
    <div class="space-y-5">
        <h2 class="border-b border-gray-200 pb-2.5 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
            {{ __('tps.msds.section3Title') }}
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="first_aid_eye" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.eyeContact') }}<span class="text-error-500">*</span>
                </label>
                <textarea
                    id="first_aid_eye"
                    name="first_aid_measures[eye_contact]"
                    rows="2"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >{{ old('first_aid_measures.eye_contact', $firstAid['eye_contact'] ?? '') }}</textarea>
                @error('first_aid_measures.eye_contact')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="first_aid_skin" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.skinContact') }}<span class="text-error-500">*</span>
                </label>
                <textarea
                    id="first_aid_skin"
                    name="first_aid_measures[skin_contact]"
                    rows="2"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >{{ old('first_aid_measures.skin_contact', $firstAid['skin_contact'] ?? '') }}</textarea>
                @error('first_aid_measures.skin_contact')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="first_aid_inhalation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.inhalation') }}<span class="text-error-500">*</span>
                </label>
                <textarea
                    id="first_aid_inhalation"
                    name="first_aid_measures[inhalation]"
                    rows="2"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >{{ old('first_aid_measures.inhalation', $firstAid['inhalation'] ?? '') }}</textarea>
                @error('first_aid_measures.inhalation')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="first_aid_ingestion" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.ingestion') }}<span class="text-error-500">*</span>
                </label>
                <textarea
                    id="first_aid_ingestion"
                    name="first_aid_measures[ingestion]"
                    rows="2"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >{{ old('first_aid_measures.ingestion', $firstAid['ingestion'] ?? '') }}</textarea>
                @error('first_aid_measures.ingestion')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Section 4: Required PPE (APD Wajib) -->
    <div class="space-y-5">
        <h2 class="border-b border-gray-200 pb-2.5 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
            {{ __('tps.msds.section4Title') }}
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="ppe_eye_face" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.ppeEyeFace') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="ppe_eye_face"
                    name="required_ppe[eye_face]"
                    value="{{ old('required_ppe.eye_face', $ppe['eye_face'] ?? '') }}"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('required_ppe.eye_face')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ppe_hands" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.ppeHands') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="ppe_hands"
                    name="required_ppe[hands]"
                    value="{{ old('required_ppe.hands', $ppe['hands'] ?? '') }}"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('required_ppe.hands')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ppe_body_feet" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.ppeBodyFeet') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="ppe_body_feet"
                    name="required_ppe[body_feet]"
                    value="{{ old('required_ppe.body_feet', $ppe['body_feet'] ?? '') }}"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('required_ppe.body_feet')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ppe_respiratory" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.ppeRespiratory') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="ppe_respiratory"
                    name="required_ppe[respiratory]"
                    value="{{ old('required_ppe.respiratory', $ppe['respiratory'] ?? '') }}"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('required_ppe.respiratory')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Section 5: Storage, Neutralizer, Featured Toggle & Private PDF Upload -->
    <div class="space-y-5">
        <h2 class="border-b border-gray-200 pb-2.5 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
            {{ __('tps.msds.section5Title') }}
        </h2>

        <div>
            <label for="neutralizer_agent" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.msds.field.neutralizer') }}
                <span class="text-xs font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
            </label>
            <input
                type="text"
                id="neutralizer_agent"
                name="neutralizer_agent"
                value="{{ old('neutralizer_agent', $msd?->neutralizer_agent) }}"
                maxlength="200"
                placeholder="Contoh: Soda Ash (Na2CO3) / Kapur"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
        </div>

        <div>
            <label for="storage_incompatibility" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.msds.field.storageIncompatibility') }}<span class="text-error-500">*</span>
            </label>
            <textarea
                id="storage_incompatibility"
                name="storage_incompatibility"
                rows="3"
                required
                class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >{{ old('storage_incompatibility', $msd?->storage_incompatibility) }}</textarea>
            @error('storage_incompatibility')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <!-- Supplier Original PDF Upload -->
            <div>
                <label for="msds_file" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.msds.field.msdsFile') }}
                </label>
                <input
                    type="file"
                    id="msds_file"
                    name="msds_file"
                    accept="application/pdf,.pdf"
                    class="block w-full rounded-lg border border-gray-300 bg-transparent text-sm text-gray-700 file:me-4 file:border-0 file:bg-brand-50 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-brand-500/15 dark:file:text-brand-300"
                />
                @if ($isEdit && $msd->file_path)
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-xs text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                        <span>{{ __('tps.msds.field.currentFile') }}</span>
                        <label class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-error-700 dark:text-error-300">
                            <input type="checkbox" name="remove_file" value="1" class="size-3.5 rounded border-gray-300 text-error-600" />
                            <span>{{ __('tps.msds.field.removeFile') }}</span>
                        </label>
                    </div>
                @endif
                @error('msds_file')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Featured Priority Toggle -->
            <div class="flex flex-col justify-end">
                <div x-data="{ featured: {{ $isFeaturedChecked ? 'true' : 'false' }} }" class="flex h-11 items-center rounded-lg border border-gray-200 px-4 dark:border-gray-800">
                    <input type="hidden" name="is_featured" value="0" />
                    <label for="is_featured" class="flex cursor-pointer items-center text-sm font-medium text-gray-700 select-none dark:text-gray-300">
                        <span class="relative">
                            <input
                                type="checkbox"
                                id="is_featured"
                                name="is_featured"
                                value="1"
                                x-model="featured"
                                class="sr-only"
                            />
                            <span
                                :class="featured ? 'border-brand-600 bg-brand-600' : 'border-gray-300 bg-transparent dark:border-gray-700'"
                                class="me-3 flex size-5 items-center justify-center rounded-md border-[1.25px] transition-colors"
                            >
                                <svg x-show="featured" x-cloak width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.6666 3.5L5.24992 9.91667L2.33325 7" stroke="white" stroke-width="1.94437" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </span>
                        <span>{{ __('tps.msds.field.isFeatured') }}</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-800">
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
        >
            {{ __('tps.common.cancel') }}
        </a>
        <button
            type="submit"
            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
        >
            {{ __($submitLabel) }}
        </button>
    </div>
</div>

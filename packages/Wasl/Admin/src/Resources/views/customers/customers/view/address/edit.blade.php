{{-- <v-edit-customer-address
    :address="address"
    @address-updated="addressUpdated"
></v-edit-customer-address>

@pushOnce('scripts')
    <!-- Customer Address Form -->
    <script
        type="text/x-template"
        id="v-edit-customer-address-template"
    >
        <div>
            <!-- Address Edit Button -->
            @if (bouncer()->hasPermission('customers.addresses.edit'))
                <p
                    class="cursor-pointer text-blue-600 transition-all hover:underline"
                    @click="$refs.customerAddressModal.toggle()"
                >
                    @lang('admin::app.customers.customers.view.address.edit.edit-btn')
                </p>
            @endif

            {!! view_render_event('bagisto.admin.customers.addresses.edit.before') !!}

            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
            >
                {!! view_render_event('bagisto.admin.customers.addresses.edit.edit_form_controls.before') !!}

                <form
                    @submit="handleSubmit($event, update)"
                    ref="createOrUpdateForm"
                >
                    <!-- Address Edit Drawer -->
                    <x-admin::drawer
                        width="350px"
                        ref="customerAddressModal"
                    >
                        <!-- Modal Header -->
                        <x-slot:header class="py-5">
                            <p class="text-lg font-bold text-gray-800 dark:text-white">
                                @lang('admin::app.customers.customers.view.address.edit.title')
                            </p>
                        </x-slot>

                        <!-- Drawer Content -->
                        <x-slot:content>

                            {!! view_render_event('bagisto.admin.customer.addresses.edit.before') !!}

                            <!-- Company Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.customers.customers.view.address.edit.company-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="hidden"
                                    name="customer_id"
                                    ::value="address.customer_id"
                                />

                                <x-admin::form.control-group.control
                                    type="hidden"
                                    name="address_id"
                                    ::value="address.id"
                                />

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="company_name"
                                    ::value="address.company_name"
                                    :label="trans('admin::app.customers.customers.view.address.edit.company-name')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.company-name')"
                                />

                                <x-admin::form.control-group.error control-name="company_name" />
                            </x-admin::form.control-group>

                            <!-- Vat Id -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.customers.customers.view.address.edit.vat-id')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="vat_id"
                                    ::value="address.vat_id"
                                    :label="trans('admin::app.customers.customers.view.address.edit.vat-id')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.vat-id')"
                                />

                                <x-admin::form.control-group.error control-name="vat_id" />
                            </x-admin::form.control-group>

                            <!-- First Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.first-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="first_name"
                                    ::value="address.first_name"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.first-name')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.first-name')"
                                />

                                <x-admin::form.control-group.error control-name="first_name" />
                            </x-admin::form.control-group>

                            <!-- Last Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.last-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="last_name"
                                    ::value="address.last_name"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.last-name')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.last-name')"
                                />

                                <x-admin::form.control-group.error control-name="last_name" />
                            </x-admin::form.control-group>

                            <!-- E-mail -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.email')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="email"
                                    ::value="address.email"
                                    rules="required|email"
                                    :label="trans('admin::app.customers.customers.view.address.edit.email')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.email')"
                                />

                                <x-admin::form.control-group.error control-name="email" />
                            </x-admin::form.control-group>

                            <!--Phone number -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.phone')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="phone"
                                    ::value="address.phone"
                                    rules="required|phone"
                                    :label="trans('admin::app.customers.customers.view.address.edit.phone')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.phone')"
                                />

                                <x-admin::form.control-group.error control-name="phone" />
                            </x-admin::form.control-group>

                            <!-- Street Address -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.street-address')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    id="address[0]"
                                    name="address[0]"
                                    ::value="address.address.split('\n')[0]"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                />

                                <x-admin::form.control-group.error
                                    class="mb-2"
                                    control-name="address[0]"
                                />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                @if (core()->getConfigData('customer.address.information.street_lines') > 1)
                                    @for ($i = 1; $i < core()->getConfigData('customer.address.information.street_lines'); $i++)
                                        <x-admin::form.control-group.control
                                            type="text"
                                            id="address[{{ $i }}]"
                                            name="address[{{ $i }}]"
                                            ::value="address.address.split('\n')[{{ $i }}]"
                                            :label="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                            :placeholder="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                        />

                                        <x-admin::form.control-group.error control-name="address[{{ $i }}]" />
                                    @endfor
                                @endif
                            </x-admin::form.control-group>

                            <!-- City -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.city')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="city"
                                    ::value="address.city"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.city')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.city')"
                                />

                                <x-admin::form.control-group.error control-name="city" />
                            </x-admin::form.control-group>

                            <!-- PostCode -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.post-code')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="postcode"
                                    ::value="address.postcode"
                                    rules="required|postcode"
                                    :label="trans('admin::app.customers.customers.view.address.edit.post-code')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.post-code')"
                                />

                                <x-admin::form.control-group.error control-name="postcode" />
                            </x-admin::form.control-group>

                            <!-- Country Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.customers.customers.view.address.edit.country')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    name="country"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.country')"
                                    v-model="address.country"
                                >
                                    @foreach (core()->countries() as $country)
                                        <option
                                            {{ $country->code === config('app.default_country') ? 'selected' : '' }}
                                            value="{{ $country->code }}"
                                        >
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="country" />
                            </x-admin::form.control-group>

                            <!-- State Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.state')
                                </x-admin::form.control-group.label>

                                <template v-if="haveStates()">
                                    <x-admin::form.control-group.control
                                        type="select"
                                        id="state"
                                        name="state"
                                        rules="required"
                                        :label="trans('admin::app.customers.customers.view.address.edit.state')"
                                        :placeholder="trans('admin::app.customers.customers.view.address.edit.state')"
                                        v-model="address.state"
                                    >
                                        <option
                                            v-for='(state, index) in countryStates[address.country]'
                                            :value="state.code"
                                        >
                                            @{{ state.default_name }}
                                        </option>
                                    </x-admin::form.control-group.control>
                                </template>

                                <template v-else>
                                    <x-admin::form.control-group.control
                                        type="text"
                                        name="state"
                                        ::value="address.state"
                                        rules="required"
                                        :label="trans('admin::app.customers.customers.view.address.edit.state')"
                                        :placeholder="trans('admin::app.customers.customers.view.address.edit.state')"
                                    />
                                </template>

                                <x-admin::form.control-group.error control-name="state" />
                            </x-admin::form.control-group>

                            <!-- Default Address -->
                            <x-admin::form.control-group class="flex items-center gap-2.5">
                                <x-admin::form.control-group.control
                                    type="checkbox"
                                    id="default_address"
                                    name="default_address"
                                    :value="1"
                                    for="default_address"
                                    :label="trans('admin::app.customers.customers.view.address.edit.default-address')"
                                    ::checked="address.default_address"
                                />

                                <label
                                    class="cursor-pointer text-xs font-medium text-gray-600 dark:text-gray-300"
                                    for="default_address"
                                >
                                    @lang('admin::app.customers.customers.view.address.edit.default-address')
                                </label>
                            </x-admin::form.control-group>

                            <x-admin::form.control-group.error control-name="default_address" />

                            {!! view_render_event('bagisto.admin.customers.edit.after') !!}

                            <!-- Modal Submission -->
                            <x-admin::button
                                button-type="submit"
                                class="primary-button w-full max-w-full justify-center"
                                :title="trans('admin::app.customers.customers.view.address.edit.save-btn-title')"
                                ::loading="isLoading"
                                ::disabled="isLoading"
                            />
                        </x-slot>
                    </x-admin::drawer>
                </form>

                {!! view_render_event('bagisto.admin.customers.addresses.edit.edit_form_controls.after') !!}

            </x-admin::form>

            {!! view_render_event('bagisto.admin.customers.addresses.edit.after') !!}
        </div>
    </script>

    <script type="module">
        app.component('v-edit-customer-address', {
            template: '#v-edit-customer-address-template',

            props: ['address'],

            emits: ['address-updated'],

            data() {
                return {
                    countryStates: @json(core()->groupedStatesByCountries()),

                    isLoading: false,
                };
            },

            methods: {
                update(params, { resetForm, setErrors }) {
                    this.isLoading = true;

                    let formData = new FormData(this.$refs.createOrUpdateForm);

                    formData.append('_method', 'put');

                    formData.append('default_address', formData.get('default_address') ? 1 : 0);

                    this.$axios.post(`{{ route('admin.customers.customers.addresses.update', '') }}/${params?.address_id}`, formData)
                        .then((response) => {
                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });

                            this.$emit('address-updated', response.data.data);

                            this.isLoading = false;

                            this.$refs.customerAddressModal.toggle();
                        })
                        .catch(error => {
                            this.isLoading = false;

                            if (error.response.status == 422) {
                                setErrors(error.response.data.errors);
                            }
                        });
                },

                haveStates() {
                    return !!this.countryStates[this.address.country]?.length;
                }
            }
        });
    </script>
@endPushOnce --}}


<v-edit-customer-address
    :address="address"
    @address-updated="addressUpdated"
></v-edit-customer-address>

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            height: 400px; /* Adjust map height as needed */
            width: 95%;
            margin-bottom: 20px;
            border-radius: 8px; /* Optional: adds rounded corners */
            border: 1px solid #ccc; /* Optional: adds a border */
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
@endpush


@pushOnce('scripts')
    
    <!-- Customer Address Form -->
    <script
        type="text/x-template"
        id="v-edit-customer-address-template"
    >
        <div>
            <!-- Address Edit Button -->
            @if (bouncer()->hasPermission('customers.addresses.edit'))
                <p
                    class="cursor-pointer text-blue-600 transition-all hover:underline"
                    @click="$refs.customerAddressModal.toggle()"
                >
                    @lang('admin::app.customers.customers.view.address.edit.edit-btn')
                </p>
            @endif

            {!! view_render_event('bagisto.admin.customers.addresses.edit.before') !!}

            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
            >
                {!! view_render_event('bagisto.admin.customers.addresses.edit.edit_form_controls.before') !!}

                <form
                    @submit="handleSubmit($event, update)"
                    ref="createOrUpdateForm"
                >
                    <!-- Address Edit Drawer -->
                    <x-admin::drawer
                        width="700px"
                        ref="customerAddressModal"
                    >
                        <!-- Modal Header -->
                        <x-slot:header class="py-5">
                            <p class="text-lg font-bold text-gray-800 dark:text-white">
                                @lang('admin::app.customers.customers.view.address.edit.title')
                            </p>
                        </x-slot>

                        <!-- Drawer Content -->
                        <x-slot:content>

                            {!! view_render_event('bagisto.admin.customer.addresses.edit.before') !!}

                            <!-- Company Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.customers.customers.view.address.edit.company-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="hidden"
                                    name="customer_id"
                                    ::value="address.customer_id"
                                />

                                <x-admin::form.control-group.control
                                    type="hidden"
                                    name="address_id"
                                    ::value="address.id"
                                />

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="company_name"
                                    ::value="address.company_name"
                                    :label="trans('admin::app.customers.customers.view.address.edit.company-name')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.company-name')"
                                />

                                <x-admin::form.control-group.error control-name="company_name" />
                            </x-admin::form.control-group>

                            <!-- Vat Id -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.customers.customers.view.address.edit.vat-id')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="vat_id"
                                    ::value="address.vat_id"
                                    :label="trans('admin::app.customers.customers.view.address.edit.vat-id')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.vat-id')"
                                />

                                <x-admin::form.control-group.error control-name="vat_id" />
                            </x-admin::form.control-group>

                            <!-- First Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.first-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="first_name"
                                    ::value="address.first_name"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.first-name')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.first-name')"
                                />

                                <x-admin::form.control-group.error control-name="first_name" />
                            </x-admin::form.control-group>

                            <!-- Last Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.last-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="last_name"
                                    ::value="address.last_name"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.last-name')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.last-name')"
                                />

                                <x-admin::form.control-group.error control-name="last_name" />
                            </x-admin::form.control-group>

                            <!-- E-mail -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.email')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="email"
                                    ::value="address.email"
                                    rules="required|email"
                                    :label="trans('admin::app.customers.customers.view.address.edit.email')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.email')"
                                />

                                <x-admin::form.control-group.error control-name="email" />
                            </x-admin::form.control-group>

                            <!--Phone number -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.phone')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="phone"
                                    ::value="address.phone"
                                    rules="required|phone"
                                    :label="trans('admin::app.customers.customers.view.address.edit.phone')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.phone')"
                                />

                                <x-admin::form.control-group.error control-name="phone" />
                            </x-admin::form.control-group>

                            <!-- Street Address -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.street-address')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    id="address[0]"
                                    name="address[0]"
                                    ::value="address.address.split('\n')[0]"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                />

                                <x-admin::form.control-group.error
                                    class="mb-2"
                                    control-name="address[0]"
                                />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                @if (core()->getConfigData('customer.address.information.street_lines') > 1)
                                    @for ($i = 1; $i < core()->getConfigData('customer.address.information.street_lines'); $i++)
                                        <x-admin::form.control-group.control
                                            type="text"
                                            id="address[{{ $i }}]"
                                            name="address[{{ $i }}]"
                                            ::value="address.address.split('\n')[{{ $i }}]"
                                            :label="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                            :placeholder="trans('admin::app.customers.customers.view.address.edit.street-address')"
                                        />

                                        <x-admin::form.control-group.error control-name="address[{{ $i }}]" />
                                    @endfor
                                @endif
                            </x-admin::form.control-group>

                            <!-- City -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.city')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="city"
                                    ::value="address.city"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.city')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.city')"
                                />

                                <x-admin::form.control-group.error control-name="city" />
                            </x-admin::form.control-group>

                            <!-- PostCode -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.post-code')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="postcode"
                                    ::value="address.postcode"
                                    rules="required|postcode"
                                    :label="trans('admin::app.customers.customers.view.address.edit.post-code')"
                                    :placeholder="trans('admin::app.customers.customers.view.address.edit.post-code')"
                                />

                                <x-admin::form.control-group.error control-name="postcode" />
                            </x-admin::form.control-group>

                            <input type="hidden" name="latitude" v-model="latitude">
                            <input type="hidden" name="longitude" v-model="longitude">
                            <div class="mb-4">
                                <button
                                type="button"
                                @click="getCurrentLocation"
                                class="secondary-button rounded-lg px-4 py-2 text-sm"
                                {{-- :disabled="! isMapReady" --}}
                            >
                                @lang('shop::app.customers.account.addresses.create.get-my-location')
                            </button>
                                <span v-if="locationStatus" :class="locationStatus === 'success' ? 'text-green-600' : 'text-red-600'">
                                    @{{ locationStatusMessage }}
                                </span>
                            </div>
                            <div id="map"></div>


                            <!-- Country Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.customers.customers.view.address.edit.country')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    name="country"
                                    rules="required"
                                    :label="trans('admin::app.customers.customers.view.address.edit.country')"
                                    v-model="address.country"
                                >
                                    @foreach (core()->countries() as $country)
                                        <option
                                            {{ $country->code === config('app.default_country') ? 'selected' : '' }}
                                            value="{{ $country->code }}"
                                        >
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="country" />
                            </x-admin::form.control-group>

                            <!-- State Name -->
                            <x-admin::form.control-group class="w-full">
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.customers.customers.view.address.edit.state')
                                </x-admin::form.control-group.label>

                                <template v-if="haveStates()">
                                    <x-admin::form.control-group.control
                                        type="select"
                                        id="state"
                                        name="state"
                                        rules="required"
                                        :label="trans('admin::app.customers.customers.view.address.edit.state')"
                                        :placeholder="trans('admin::app.customers.customers.view.address.edit.state')"
                                        v-model="address.state"
                                    >
                                        <option
                                            v-for='(state, index) in countryStates[address.country]'
                                            :value="state.code"
                                        >
                                            @{{ state.default_name }}
                                        </option>
                                    </x-admin::form.control-group.control>
                                </template>

                                <template v-else>
                                    <x-admin::form.control-group.control
                                        type="text"
                                        name="state"
                                        ::value="address.state"
                                        rules="required"
                                        :label="trans('admin::app.customers.customers.view.address.edit.state')"
                                        :placeholder="trans('admin::app.customers.customers.view.address.edit.state')"
                                    />
                                </template>

                                <x-admin::form.control-group.error control-name="state" />
                            </x-admin::form.control-group>

                            <!-- Default Address -->
                            <x-admin::form.control-group class="flex items-center gap-2.5">
                                <x-admin::form.control-group.control
                                    type="checkbox"
                                    id="default_address"
                                    name="default_address"
                                    :value="1"
                                    for="default_address"
                                    :label="trans('admin::app.customers.customers.view.address.edit.default-address')"
                                    ::checked="address.default_address"
                                />

                                <label
                                    class="cursor-pointer text-xs font-medium text-gray-600 dark:text-gray-300"
                                    for="default_address"
                                >
                                    @lang('admin::app.customers.customers.view.address.edit.default-address')
                                </label>
                            </x-admin::form.control-group>

                            <x-admin::form.control-group.error control-name="default_address" />

                            {!! view_render_event('bagisto.admin.customers.edit.after') !!}

                            <!-- Modal Submission -->
                            <x-admin::button
                                button-type="submit"
                                class="primary-button w-full max-w-full justify-center"
                                :title="trans('admin::app.customers.customers.view.address.edit.save-btn-title')"
                                ::loading="isLoading"
                                ::disabled="isLoading"
                            />
                        </x-slot>
                    </x-admin::drawer>
                </form>

                {!! view_render_event('bagisto.admin.customers.addresses.edit.edit_form_controls.after') !!}

            </x-admin::form>

            {!! view_render_event('bagisto.admin.customers.addresses.edit.after') !!}
        </div>
    </script>
    <script type="module">
        app.component('v-edit-customer-address', {
            template: '#v-edit-customer-address-template',
    
            props: ['address'],
    
            emits: ['address-updated'],
    
            data() {
                return {
                    countryStates: @json(core()->groupedStatesByCountries()),
                    isLoading: false,
    
                    // خصائص لوظيفة الخريطة
                    latitude: this.address?.latitude,
                    longitude: this.address?.longitude,
                    locationStatus: null,
                    locationStatusMessage: '',
                    map: null,
                    marker: null,
                    isMapReady: false, // خاصية جديدة لتتبع جاهزية الخريطة
                };
            },
    
            watch: {
                /**
                 * نراقب خاصية 'address' لإعادة تهيئة الخريطة في كل مرة يتم فيها
                 * اختيار عنوان جديد، مما يضمن أن حاوية الخريطة موجودة في الـ DOM.
                 */
                address(newAddress) {
                    // إعادة تعيين حالة جاهزية الخريطة
                    this.isMapReady = false;
                    
                    if (newAddress) {
                        this.latitude = newAddress.latitude;
                        this.longitude = newAddress.longitude;
                        
                        // استخدام $nextTick للانتظار حتى يتم عرض النافذة المنبثقة بالكامل
                        this.$nextTick(() => {
                            this.initMap();
                        });
                    }
                },
            },
    
            methods: {
                update(params, { resetForm, setErrors }) {
                    this.isLoading = true;
    
                    let formData = new FormData(this.$refs.createOrUpdateForm);
                    formData.append('_method', 'put');
                    formData.append('default_address', formData.get('default_address') ? 1 : 0);
                    
                    // إضافة خطوط الطول والعرض لبيانات النموذج
                    formData.append('latitude', this.latitude);
                    formData.append('longitude', this.longitude);
    
                    this.$axios.post(`{{ route('admin.customers.customers.addresses.update', '') }}/${params?.address_id}`, formData)
                        .then((response) => {
                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                            this.$emit('address-updated', response.data.data);
                            this.isLoading = false;
                            this.$refs.customerAddressModal.toggle();
                        })
                        .catch(error => {
                            this.isLoading = false;
                            if (error.response.status == 422) {
                                setErrors(error.response.data.errors);
                            }
                        });
                },
    
                haveStates() {
                    return !!this.countryStates[this.address.country]?.length;
                },
    
                initMap() {
                    // تدمير أي نسخة خريطة موجودة لمنع التكرار
                    if (this.map) {
                        this.map.remove();
                    }
    
                    // التأكد من وجود حاوية الخريطة قبل التهيئة.
                    if (!document.getElementById('map')) {
                        console.error('Error: Map container with id "map" not found in the DOM.');
                        return;
                    }
                    
                    const defaultLat = this.latitude || 15.3747456;
                    const defaultLon = this.longitude || 44.2007552;
    
                    this.map = L.map('map').setView([defaultLat, defaultLon], 13);
    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(this.map);
    
                    // الانتظار حتى يتم تحميل الخريطة بالكامل قبل تفعيل الزر
                    this.map.on('load', () => {
                        this.isMapReady = true;
                    });
    
                    this.marker = L.marker([defaultLat, defaultLon]).addTo(this.map)
                        .bindPopup("موقعك")
                        .openPopup();
    
                    this.map.on('click', (e) => {
                        this.latitude = e.latlng.lat;
                        this.longitude = e.latlng.lng;
                        this.marker.setLatLng(e.latlng);
                        this.marker.setPopupContent(`موقع جديد: ${this.latitude.toFixed(6)}, ${this.longitude.toFixed(6)}`).openPopup();
                        this.locationStatus = 'success';
                        this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.location-selected-manually')";
                    });
                },
    
                getCurrentLocation() {
                    // هام: التحقق مما إذا كانت الخريطة قد تمت تهيئتها قبل محاولة استخدامها.
                    if (!this.map) {
                        console.warn('Map not initialized yet. Please wait for the modal to load.');
                        this.locationStatus = 'error';
                        this.locationStatusMessage = 'الخريطة لم تُحمَّل بعد، يرجى الانتظار.';
                        return;
                    }
    
                    if (! navigator.geolocation) {
                        this.locationStatus = 'error';
                        this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.geolocation-not-supported')";
                        return;
                    }
    
                    this.locationStatus = null;
                    this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.getting-location')";
    
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.latitude = position.coords.latitude;
                            this.longitude = position.coords.longitude;
                            this.locationStatus = 'success';
                            this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.location-found')";
    
                            this.map.setView([this.latitude, this.longitude], 16);
                            this.marker.setLatLng([this.latitude, this.longitude]);
                            this.marker.setPopupContent(`الموقع الحالي: ${this.latitude.toFixed(6)}, ${this.longitude.toFixed(6)}`).openPopup();
                            console.log('Latitude:', this.latitude, 'Longitude:', this.longitude);
                        },
                        (error) => {
                            this.locationStatus = 'error';
                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.permission-denied')";
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.position-unavailable')";
                                    break;
                                case error.TIMEOUT:
                                    this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.timeout')";
                                    break;
                                default:
                                    this.locationStatusMessage = "@lang('shop::app.customers.account.addresses.create.unknown-error')";
                                    break;
                            }
                            console.error('Geolocation error:', error);
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                }
            }
        });
    </script>
    
    
    
    
    

@endPushOnce
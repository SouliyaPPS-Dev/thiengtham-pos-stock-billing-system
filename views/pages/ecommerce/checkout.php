<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-muted-foreground mb-6">
        <a href="<?= url('/shop') ?>" class="hover:text-sky-600 transition-colors"><i class="fas fa-store"></i></a>
        <span>/</span>
        <a href="<?= url('/cart') ?>" class="hover:text-sky-600 transition-colors">ກະຕ່າສິນຄ້າ</a>
        <span>/</span>
        <span class="text-foreground/85 font-bold">ຊຳລະເງິນ</span>
    </div>

    <h1 class="text-2xl md:text-3xl font-black text-foreground mb-8">ຊຳລະເງິນ</h1>

    <?php if (empty($cart)): ?>
    <div class="text-center py-20">
        <div class="w-24 h-24 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-shopping-cart text-4xl text-gray-300"></i>
        </div>
        <h3 class="text-lg font-bold text-foreground mb-2">ກະຕ່າສິນຄ້າວ່າງເປົ່າ</h3>
        <a href="<?= url('/products') ?>" class="inline-flex items-center gap-2 bg-sky-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-sky-700 transition-all">ເລີ່ມຊື້ເລີຍ</a>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form id="checkout-form" action="<?= url('/checkout/process') ?>" method="POST" class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-card rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-black text-foreground mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-sky-100 flex items-center justify-center text-sky-600 text-sm"><i class="fas fa-user"></i></span>
                        ຂໍ້ມູນຜູ້ຮັບສິນຄ້າ
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ຊື່ ແລະ ນາມສະກຸນ <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" value="<?= htmlspecialchars($customer['fullname'] ?? '') ?>" required class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm">
                        </div>
                        <div>
                            <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ເບີໂທລະສັບ <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_phone" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" required class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ອີເມວ</label>
                            <input type="email" name="customer_email" value="<?= htmlspecialchars($customer['email'] ?? '') ?>" class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm">
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-card rounded-2xl border border-border p-6"
                     x-data="addressPicker({
                        province: '<?= htmlspecialchars($customer['province'] ?? 'ນະຄອນຫຼວງວຽງຈັນ') ?>',
                        district: '<?= htmlspecialchars($customer['district'] ?? 'ໄຊເສດຖາ') ?>',
                        village: '<?= htmlspecialchars($customer['village'] ?? '') ?>'
                     })">
                    <h3 class="text-lg font-black text-foreground mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600 text-sm"><i class="fas fa-map-marker-alt"></i></span>
                        ທີ່ຢູ່ຈັດສົ່ງ
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Province -->
                        <div class="relative" @click.outside="provinceOpen = false">
                            <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ແຂວງ</label>
                            <div class="relative">
                                <input type="text" x-model="provinceSearch" @focus="provinceOpen = true; provinceSearch = ''" @input="provinceOpen = true"
                                       placeholder="ຄົ້ນຫາແຂວງ..." autocomplete="off"
                                       class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm pr-10">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground text-xs" x-show="!provinceOpen">
                                    <i class="fas fa-chevron-down"></i>
                                </span>
                            </div>
                            <template x-if="provinceOpen && filteredProvinces.length">
                                <div class="absolute z-50 mt-1 w-full bg-card border border-border rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                    <template x-for="p in filteredProvinces" :key="p">
                                        <div @click="selectProvince(p)" class="px-4 py-2.5 cursor-pointer text-sm hover:bg-primary/10 hover:text-primary transition-colors"
                                             :class="p === province ? 'bg-primary/10 text-primary font-bold' : 'text-foreground'">
                                            <span x-text="p"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <input type="hidden" name="shipping_province" x-model="province">
                        </div>
                        <!-- District -->
                        <div class="relative" @click.outside="districtOpen = false">
                            <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ເມືອງ</label>
                            <div class="relative">
                                <input type="text" x-model="districtSearch" @focus="districtOpen = true; districtSearch = ''" @input="districtOpen = true"
                                       placeholder="ຄົ້ນຫາເມືອງ..." autocomplete="off"
                                       class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm pr-10">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground text-xs" x-show="!districtOpen">
                                    <i class="fas fa-chevron-down"></i>
                                </span>
                            </div>
                            <template x-if="districtOpen && filteredDistricts.length">
                                <div class="absolute z-50 mt-1 w-full bg-card border border-border rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                    <template x-for="d in filteredDistricts" :key="d">
                                        <div @click="selectDistrict(d)" class="px-4 py-2.5 cursor-pointer text-sm hover:bg-primary/10 hover:text-primary transition-colors"
                                             :class="d === district ? 'bg-primary/10 text-primary font-bold' : 'text-foreground'">
                                            <span x-text="d"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <input type="hidden" name="shipping_district" x-model="district">
                        </div>
                        <!-- Village -->
                        <div class="relative" @click.outside="villageOpen = false">
                            <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ບ້ານ</label>
                            <div class="relative">
                                <input type="text" x-model="villageSearch" @focus="villageOpen = true" @input="village = villageSearch = $el.value; searchVillage($el.value)"
                                       placeholder="ຄົ້ນຫາບ້ານ..." autocomplete="off"
                                       class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm pr-10">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground text-xs" x-show="villageLoading">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </div>
                            <template x-if="villageOpen && villageResults.length">
                                <div class="absolute z-50 mt-1 w-full bg-card border border-border rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                    <template x-for="v in villageResults" :key="v">
                                        <div @click="selectVillage(v)" class="px-4 py-2.5 cursor-pointer text-sm hover:bg-primary/10 hover:text-primary transition-colors"
                                             :class="v === village ? 'bg-primary/10 text-primary font-bold' : 'text-foreground'">
                                            <span x-text="v"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <input type="hidden" name="shipping_village" x-model="village">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="text-sm font-bold text-foreground/85 mb-1.5 block">ທີ່ຢູ່ແບບລະອຽດ <span class="text-red-500">*</span></label>
                        <textarea name="shipping_address" rows="2" required class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm" placeholder="ເລກທີ, ຖະໜົນ, ຂໍ້ມູນເພີ່ມເຕີມ..."><?= htmlspecialchars($customer['address'] ?? '') ?></textarea>
                    </div>
            </div>

            <!-- GPS Location -->
            <div class="bg-card rounded-2xl border border-border shadow-sm p-6 md:p-8">
                <div class="flex items-center gap-3 mb-4 pb-4 border-b border-gray-50">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-200">
                        <i class="fas fa-map-marked-alt text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-foreground">ຕຳແໜ່ງທີ່ຕັ້ງ GPS ຂອງທີ່ຢູ່ຈັດສົ່ງ</h2>
                    </div>
                </div>
                <div class="flex gap-2 mb-2">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground text-xs"></i>
                        <input type="text" id="map-search-checkout" placeholder="ຄົ້ນຫາສະຖານທີ່..." class="w-full pl-8 pr-3 py-2 border border-border rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none" oninput="searchLocation(this.value, 'checkout')">
                    </div>
                    <button type="button" onclick="getCurrentLocation('checkout')" class="px-3 py-2 bg-sky-50 text-sky-600 rounded-xl text-xs font-bold hover:bg-sky-100 transition-all whitespace-nowrap flex items-center gap-1.5">
                        <i class="fas fa-location-dot"></i> ຕຳແໜ່ງປັດຈຸບັນ
                    </button>
                </div>
                <div id="map-checkout" class="w-full h-72 rounded-xl border border-border relative z-10"></div>
                <div class="flex items-center justify-between mt-2">
                    <div class="flex gap-3">
                        <span class="text-xs text-muted-foreground">ເສັ້ນຂວາງ: <span id="lat-display" class="font-bold text-foreground"><?= htmlspecialchars($customer['latitude'] ?? '17.977') ?></span></span>
                        <span class="text-xs text-muted-foreground">ເສັ້ນແວງ: <span id="lng-display" class="font-bold text-foreground"><?= htmlspecialchars($customer['longitude'] ?? '102.639') ?></span></span>
                    </div>
                    <a id="gmaps-link" href="https://www.google.com/maps?q=<?= htmlspecialchars($customer['latitude'] ?? '17.977') ?>,<?= htmlspecialchars($customer['longitude'] ?? '102.639') ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg text-[11px] font-bold transition-all">
                        <i class="fab fa-google"></i> Google Maps
                    </a>
                </div>
                <p class="text-xs text-muted-foreground mt-1">ກົດເທິງແຜນທີ່ເພື່ອເລືອກຕຳແໜ່ງ</p>
                <input type="hidden" name="shipping_latitude" id="shipping_latitude" value="<?= htmlspecialchars($customer['latitude'] ?? '17.977') ?>">
                <input type="hidden" name="shipping_longitude" id="shipping_longitude" value="<?= htmlspecialchars($customer['longitude'] ?? '102.639') ?>">
            </div>

                <!-- Payment Method -->
                <div class="bg-card rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-black text-foreground mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600 text-sm"><i class="fas fa-credit-card"></i></span>
                        ວິທີການຊຳລະເງິນ
                    </h3>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-4 border border-border rounded-xl cursor-pointer hover:border-sky-200 transition-all has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50">
                            <input type="radio" name="payment_method" value="cod" checked class="accent-sky-600">
                            <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-foreground">ເງິນສົດປາຍທາງ (COD)</p>
                                <p class="text-xs text-muted-foreground">ຊຳລະເມື່ອໄດ້ຮັບສິນຄ້າ</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border border-border rounded-xl cursor-pointer hover:border-sky-200 transition-all has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50">
                            <input type="radio" name="payment_method" value="qr" class="accent-sky-600">
                            <div class="w-10 h-10 rounded-lg bg-sky-100 flex items-center justify-center text-sky-600">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-foreground">QR Code</p>
                                <p class="text-xs text-muted-foreground">ສະແກນ QR ຈ່າຍຜ່ານແອັບທະນາຄານ</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-card rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-black text-foreground mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-foreground/70 text-sm"><i class="fas fa-sticky-note"></i></span>
                        ຫມາຍເຫດ (ບໍ່ບັງຄັບ)
                    </h3>
                    <textarea name="notes" rows="2" class="w-full px-4 py-3 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm" placeholder="ຂໍ້ຄວາມເພີ່ມເຕີມ..."></textarea>
                </div>

                <button type="submit" class="w-full py-4 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl transition-all active:scale-[0.98] text-lg shadow-lg shadow-sky-200 flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i> ສັ່ງຊື້
                </button>
            </form>
        </div>

        <script>
        var LAOS_ADDRESSES = {
            "ນະຄອນຫຼວງວຽງຈັນ": ["ຈັນທະບູລີ", "ສີໂຄດຕະບອງ", "ໄຊເສດຖາ", "ສີສັດຕະນາກ", "ນາຊາຍທອງ", "ໄຊທານີ", "ຫາດຊາຍຟອງ", "ສັງທອງ", "ປາກງື່ມ"],
            "ຜົ້ງສາລີ": ["ຜົ້ງສາລີ", "ໃໝ່", "ຂາ", "ສຳພັນ", "ບຸນເໜືອ", "ຍອດອູ", "ບຸນໃຕ້"],
            "ຫຼວງນໍ້າທາ": ["ຫຼວງນໍ້າທາ", "ສິງ", "ລອງ", "ວຽງພູຄາ", "ນາແລ"],
            "ອຸດົມໄຊ": ["ໄຊ", "ຫຼາ", "ນາໝໍ້", "ງາ", "ແບງ", "ຮຸນ", "ປາກແບງ"],
            "ບໍ່ແກ້ວ": ["ຫ້ວຍຊາຍ", "ຕົ້ນເຜິ້ງ", "ເມິງ", "ຜາອຸດົມ", "ປາກທາ"],
            "ຫຼວງພະບາງ": ["ຫຼວງພະບາງ", "ຊຽງເງິນ", "ນານ", "ປາກອູ", "ນ້ຳບາກ", "ງອຍ", "ປາກແຊງ", "ໂພນໄຊ", "ຈອມເພັດ", "ວຽງຄຳ", "ພູຄູນ", "ໂພນທອງ"],
            "ຫົວພັນ": ["ຊຳເໜືອ", "ຊຽງຄໍ້", "ຮ້າມ", "ແວງ", "ແພກ", "ສົບເບົາ", "ບໍ່ແຕນ", "ກວັນ", "ຊຳໃຕ້", "ເມືອງຊຳ"],
            "ໄຊຍະບູລີ": ["ໄຊຍະບູລີ", "ຄອບ", "ຫົງສາ", "ເງິນ", "ຊຽງຮ່ອນ", "ພຽງ", "ປາກລາຍ", "ແກ່ນທ້າວ", "ບໍ່ແກ່ນ", "ທົ່ງມີໄຊ"],
            "ຊຽງຂວາງ": ["ແປກ", "ຄຳ", "ໜອງແຮດ", "ຄູນ", "ໝອກ", "ພູກູດ", "ພວານ"],
            "ວຽງຈັນ": ["ໂພນໂຮງ", "ທຸລະຄົມ", "ແກ້ວອຸດົມ", "ກາສີ", "ວັງວຽງ", "ເຟືອງ", "ຊະນະຄາມ", "ແມດ", "ວຽງຄຳ", "ຫີນເໝືອງ", "ໝື່ນ"],
            "ບໍລິຄຳໄຊ": ["ປາກຊັນ", "ທ່າພະບາດ", "ປາກກະດິງ", "ບໍລິຄັນ", "ວຽງທອງ", "ໄຊຈຳພອນ"],
            "ຄຳມ່ວນ": ["ທ່າແຂກ", "ມະຫາໄຊ", "ໜອງບົກ", "ຫີນບູນ", "ຍົມມະລາດ", "ບົວລະພາ", "ນາກາຍ", "ຊຽງບົວທອງ", "ຄູນຄຳ"],
            "ສະຫວັນນະເຂດ": ["ໄກສອນ ພົມວິຫານ", "ອຸດູມພອນ", "ອາດສະພັງທອງ", "ພີນ", "ເຊໂປນ", "ນອງ", "ທ່າປາງທອງ", "ສອງຄອນ", "ຈຳພອນ", "ຊົນບູລີ", "ໄຊບູລີ", "ວຽງໄຊ"],
            "ສາລະວັນ": ["ສາລະວັນ", "ຕະໂອ້ຍ", "ຕຸ້ມລານ", "ລະຄອນເພັງ", "ວາປີ", "ຄົງເຊໂດນ", "ເລົ່າງາມ", "ສະມ້ວຍ"],
            "ເຊກອງ": ["ເຊກອງ", "ລະມາມ", "ກະເຕື", "ທ່າແຕງ"],
            "ຈຳປາສັກ": ["ປາກເຊ", "ຊະນະສົມບູນ", "ປາກຊ່ອງ", "ຈຳປາສັກ", "ມຸນລະປະໂມກ", "ໂຂງ", "ສຸຂຸມາ", "ບາຈຽງຈະເລີນສຸກ"],
            "ອັດຕະປື": ["ສະໝັກຊີ", "ຊຽງໃໝ່", "ບົງ", "ສານໄຊ", "ກົກມ່ວງ"],
            "ໄຊສົມບູນ": ["ອະນຸວັງ", "ລ້ອງແຈ້ງ", "ຮົ່ມ", "ທ່າໂທມ"]
        };

        function addressPicker(initial) {
            return {
                province: initial.province || '',
                district: initial.district || '',
                village: initial.village || '',
                provinceSearch: initial.province || '',
                districtSearch: initial.district || '',
                villageSearch: initial.village || '',
                provinceOpen: false,
                districtOpen: false,
                villageOpen: false,
                villageLoading: false,
                villageResults: [],
                _villageTimer: null,

                get provinces() {
                    return Object.keys(LAOS_ADDRESSES);
                },

                get filteredProvinces() {
                    var s = (this.provinceSearch || '').trim().toLowerCase();
                    if (!s) return this.provinces;
                    return this.provinces.filter(function(p) { return p.toLowerCase().indexOf(s) !== -1; });
                },

                get districts() {
                    return LAOS_ADDRESSES[this.province] || [];
                },

                get filteredDistricts() {
                    var s = (this.districtSearch || '').trim().toLowerCase();
                    var d = this.districts;
                    if (!s) return d;
                    return d.filter(function(d) { return d.toLowerCase().indexOf(s) !== -1; });
                },

                selectProvince: function(p) {
                    this.province = p;
                    this.provinceSearch = p;
                    this.provinceOpen = false;
                    this.district = '';
                    this.districtSearch = '';
                    this.village = '';
                    this.villageSearch = '';
                    this.villageResults = [];
                    this.updateMapFromAddress();
                },

                selectDistrict: function(d) {
                    this.district = d;
                    this.districtSearch = d;
                    this.districtOpen = false;
                    this.village = '';
                    this.villageSearch = '';
                    this.villageResults = [];
                    this.updateMapFromAddress();
                },

                searchVillage: function(q) {
                    var self = this;
                    if (this._villageTimer) clearTimeout(this._villageTimer);
                    q = (q || '').trim();
                    if (q.length < 2) {
                        this.villageResults = [];
                        this.villageOpen = false;
                        return;
                    }
                    this._villageTimer = setTimeout(function() {
                        self.villageLoading = true;
                        var bounds = '';
                        var pName = self.province;
                        if (pName === 'ນະຄອນຫຼວງວຽງຈັນ') bounds = '18.0,102.4,18.2,102.8';
                        var url = 'https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q + ', ' + pName + ', ລາວ') + '&limit=10&countrycodes=la' + (bounds ? '&bounded=1&viewbox=' + bounds : '');
                        fetch(url)
                            .then(function(r) { return r.json(); })
                            .then(function(data) {
                                var names = [];
                                for (var i = 0; i < data.length; i++) {
                                    var name = data[i].display_name.split(',')[0].trim();
                                    if (names.indexOf(name) === -1 && name.length > 0) names.push(name);
                                }
                                self.villageResults = names;
                                self.villageOpen = names.length > 0;
                                self.villageLoading = false;
                            })
                            .catch(function() {
                                self.villageLoading = false;
                            });
                    }, 400);
                },

                selectVillage: function(v) {
                    this.village = v;
                    this.villageSearch = v;
                    this.villageOpen = false;
                    this.updateMapFromAddress();
                },

                updateMapFromAddress: function() {
                    var p = this.province;
                    var d = this.district;
                    var v = this.village;
                    if (!p) return;
                    var q = v ? v + ', ' : '';
                    q += d ? d + ', ' : '';
                    q += p + ', ລາວ';
                    var ctx = window['__map_checkout'];
                    if (!ctx || !ctx.map) return;
                    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(q) + '&limit=1&countrycodes=LA')
                        .then(function(r) { return r.json(); })
                        .then(function(data) {
                            if (data.length > 0) {
                                var lat = parseFloat(data[0].lat);
                                var lng = parseFloat(data[0].lon);
                                if (ctx.placeMarker) {
                                    ctx.placeMarker({lat: lat, lng: lng});
                                    ctx.map.setView([lat, lng], 15);
                                }
                            }
                        })
                        .catch(function() {});
                }
            };
        }
        </script>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-card rounded-2xl border border-border p-6 sticky top-28">
                <h3 class="text-lg font-black text-foreground mb-4">ສະຫຼຸບຄຳສັ່ງຊື້</h3>
                <div class="space-y-4 max-h-80 overflow-y-auto mb-4">
                    <?php foreach ($cart as $item): ?>
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 rounded-xl bg-gray-50 overflow-hidden flex-shrink-0">
                            <?php if (!empty($item['image'])): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-box"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-foreground truncate"><?= htmlspecialchars($item['name']) ?></p>
                            <p class="text-xs text-muted-foreground">x<?= (int)($item['quantity'] ?? 0) ?></p>
                        </div>
                        <span class="text-sm font-black text-foreground"><?= number_format((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1), 0) ?> ກີບ</span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="border-t border-border pt-4 space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted-foreground">ລາຄາລວມ</span>
                        <span class="font-bold"><?= number_format((float)$subtotal, 0) ?> ກີບ</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted-foreground">ຄ່າຈັດສົ່ງ</span>
                        <span class="font-bold text-emerald-600">ຟຣີ</span>
                    </div>
                    <div class="border-t border-border pt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-base font-black text-foreground">ລວມທັງໝົດ</span>
                            <span class="text-xl font-black text-sky-600"><?= number_format((float)$grandTotal, 0) ?> ກີບ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

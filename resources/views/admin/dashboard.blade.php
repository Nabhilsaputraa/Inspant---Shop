<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Inspant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --primary-bg: #0a0a0a;
            --text-primary: #ffffff;
            --text-secondary: #e5e5e5;
            --text-tertiary: #a3a3a3;
            --accent-primary: #3b82f6;
            --accent-danger: #ef4444;
            --accent-success: #10b981;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            background: var(--primary-bg);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }

        .inspant-logo {
            font-size: 1.75rem;
            font-weight: 800;
        }
        .inspant-logo span {
            color: aqua;
        }

        .tab-btn {
            position: relative;
        }
        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-primary);
            transition: width 0.3s ease;
        }
        .tab-btn.active::after {
            width: 100%;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }
        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="fixed inset-0 z-[-1]"
         style="background: radial-gradient(600px circle at 20% 30%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
                 radial-gradient(400px circle at 80% 70%, rgba(249, 115, 22, 0.03) 0%, transparent 50%);">
    </div>

    <!-- Header -->
    <header class="sticky top-0 bg-gray-900/90 backdrop-blur-lg border-b border-gray-800 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="inspant-logo">Inspant<span>.</span></div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="font-semibold">{{ auth()->user()->name }}</div>
                        <div class="text-sm text-gray-400">Administrator</div>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg font-semibold transition-colors">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-8" x-data="dashboard()">
        <div class="flex flex-wrap gap-2 mb-8 border-b border-gray-800">
            <button @click="activeTab = 'stats'; loadStats()" 
                    :class="activeTab === 'stats' ? 'text-white bg-blue-600/20 border-blue-500' : 'text-gray-400 hover:text-white hover:bg-gray-800/50'"
                    class="tab-btn px-6 py-3 rounded-t-lg font-semibold border-b-2 border-transparent transition-colors">
                📊 Dashboard
            </button>
            <button @click="activeTab = 'products'; loadProducts()" 
                    :class="activeTab === 'products' ? 'text-white bg-blue-600/20 border-blue-500' : 'text-gray-400 hover:text-white hover:bg-gray-800/50'"
                    class="tab-btn px-6 py-3 rounded-t-lg font-semibold border-b-2 border-transparent transition-colors">
                📦 Products
            </button>
            <button @click="activeTab = 'categories'; loadCategories()" 
                    :class="activeTab === 'categories' ? 'text-white bg-blue-600/20 border-blue-500' : 'text-gray-400 hover:text-white hover:bg-gray-800/50'"
                    class="tab-btn px-6 py-3 rounded-t-lg font-semibold border-b-2 border-transparent transition-colors">
                🏷️ Categories
            </button>
            <button @click="activeTab = 'transactions'; loadTransactions()" 
                    :class="activeTab === 'transactions' ? 'text-white bg-blue-600/20 border-blue-500' : 'text-gray-400 hover:text-white hover:bg-gray-800/50'"
                    class="tab-btn px-6 py-3 rounded-t-lg font-semibold border-b-2 border-transparent transition-colors">
                💰 Transactions
            </button>
            <button @click="activeTab = 'users'; loadUsers()" 
                    :class="activeTab === 'users' ? 'text-white bg-blue-600/20 border-blue-500' : 'text-gray-400 hover:text-white hover:bg-gray-800/50'"
                    class="tab-btn px-6 py-3 rounded-t-lg font-semibold border-b-2 border-transparent transition-colors">
                👥 Users
            </button>
        </div>

        <!-- Tab Content -->
        <div class="space-y-6">
            <div x-show="activeTab === 'stats'" x-transition>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="glass-card p-6 rounded-xl transition-transform hover:scale-[1.02]">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-300">Today's Revenue</h3>
                            <span class="text-2xl">💰</span>
                        </div>
                        <p class="text-3xl font-bold text-green-400">${{ number_format($todayOmset, 2) }}</p>
                        <p class="text-sm text-gray-400 mt-2">Updated just now</p>
                    </div>
                    
                    <div class="glass-card p-6 rounded-xl transition-transform hover:scale-[1.02]">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-300">Monthly Revenue</h3>
                            <span class="text-2xl">📈</span>
                        </div>
                        <p class="text-3xl font-bold text-blue-400">${{ number_format($monthOmset, 2) }}</p>
                        <p class="text-sm text-gray-400 mt-2">This month</p>
                    </div>
                    
                    <div class="glass-card p-6 rounded-xl transition-transform hover:scale-[1.02]">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-300">Yearly Revenue</h3>
                            <span class="text-2xl">🎯</span>
                        </div>
                        <p class="text-3xl font-bold text-purple-400">${{ number_format($yearOmset, 2) }}</p>
                        <p class="text-sm text-gray-400 mt-2">This year</p>
                    </div>
                </div>

                <!-- Best Sellers -->
                <div class="glass-card p-6 rounded-xl">
                    <h2 class="text-xl font-bold mb-6">🔥 Best Selling Products</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-800">
                                    <th class="py-3 text-left text-gray-400 font-semibold">Product</th>
                                    <th class="py-3 text-left text-gray-400 font-semibold">Sold</th>
                                    <th class="py-3 text-left text-gray-400 font-semibold">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bestSelling as $item)
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors">
                                    <td class="py-4 font-medium">{{ $item->product_name }}</td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm">
                                            {{ $item->total_qty }} units
                                        </span>
                                    </td>
                                    <td class="py-4 font-bold text-green-400">
                                        ${{ number_format($item->total_qty * ($item->price ?? 0), 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Products Tab -->
            <div x-show="activeTab === 'products'" x-transition>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Product Management</h2>
                    <button @click="showProductForm = true; loadCategoryOptions()" 
                            class="px-5 py-2.5 bg-green-600 hover:bg-green-700 rounded-lg font-semibold flex items-center gap-2 transition-colors">
                        <span>+</span> Add Product
                    </button>
                </div>
                <div x-show="loadingProducts" class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                    <p class="mt-4 text-gray-400">Loading products...</p>
                </div>
                <div x-show="!loadingProducts" class="glass-card rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-800/50">
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Image</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Name</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Category</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Price</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Stock</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="products-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Categories Tab -->
            <div x-show="activeTab === 'categories'" x-transition>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Category Management</h2>
                    <button @click="showCategoryForm = true" 
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 rounded-lg font-semibold flex items-center gap-2 transition-colors">
                        <span>+</span> Add Category
                    </button>
                </div>
                <div x-show="loadingCategories" class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                    <p class="mt-4 text-gray-400">Loading categories...</p>
                </div>
                <div x-show="!loadingCategories" class="glass-card rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-800/50">
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">ID</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Name</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Products</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="categories-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Transactions Tab -->
            <div x-show="activeTab === 'transactions'" x-transition>
                <h2 class="text-2xl font-bold mb-6">Transaction History</h2>
                <div x-show="loadingTransactions" class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                    <p class="mt-4 text-gray-400">Loading transactions...</p>
                </div>
                <div x-show="!loadingTransactions" class="glass-card rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-800/50">
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Order ID</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Customer</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Date</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Total</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Status</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Details</th>
                                </tr>
                            </thead>
                            <tbody id="transactions-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Users Tab -->
            <div x-show="activeTab === 'users'" x-transition>
                <h2 class="text-2xl font-bold mb-6">User Management</h2>
                <div x-show="loadingUsers" class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                    <p class="mt-4 text-gray-400">Loading users...</p>
                </div>
                <div x-show="!loadingUsers" class="glass-card rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-800/50">
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">ID</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Name</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Email</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Role</th>
                                    <th class="py-4 px-6 text-left text-gray-400 font-semibold">Joined</th>
                                </tr>
                            </thead>
                            <tbody id="users-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->
        <div x-show="showProductForm" 
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="glass-card w-full max-w-2xl rounded-xl p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold">Add New Product</h3>
                    <button @click="showProductForm = false; resetProductForm()" 
                            class="text-gray-400 hover:text-white text-xl">
                        ✕
                    </button>
                </div>
                
                <form id="product-form" @submit.prevent="saveProduct" enctype="multipart/form-data" class="space-y-4">
                    <div x-show="productImagePreview" class="mb-4">
                        <img :src="productImagePreview" alt="Preview" class="w-32 h-32 object-cover rounded-lg mx-auto">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Product Name *</label>
                                <input type="text" name="name" placeholder="Enter product name" required
                                    class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Category *</label>
                                <select name="category_id" required
                                        class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors">
                                    <option value="">Select Category</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Price *</label>
                                    <input type="number" step="0.01" name="price" placeholder="0.00" required min="0"
                                        class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Stock *</label>
                                    <input type="number" name="stock" placeholder="0" required min="0"
                                        class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Product Image</label>
                                <input type="file" name="image" accept="image/*" @change="previewProductImage"
                                    class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-colors">
                                <p class="text-xs text-gray-400 mt-2">Max 2MB. Allowed: JPG, PNG, GIF, WEBP</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                            <textarea name="description" placeholder="Enter product description" rows="8"
                                    class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors resize-none"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-800">
                        <button type="button" @click="showProductForm = false; resetProductForm()"
                                class="px-5 py-2.5 border border-gray-700 text-gray-300 hover:text-white hover:border-gray-600 rounded-lg font-semibold transition-colors">
                            Cancel
                        </button>
                        <button type="submit" :disabled="savingProduct"
                                :class="savingProduct ? 'opacity-50 cursor-not-allowed' : ''"
                                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-colors flex items-center gap-2">
                            <span x-show="savingProduct" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></span>
                            <span x-text="savingProduct ? 'Saving...' : 'Save Product'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Category Modal -->
        <div x-show="showCategoryForm" 
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="glass-card w-full max-w-md rounded-xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold">Add New Category</h3>
                    <button @click="showCategoryForm = false; resetCategoryForm()" class="text-gray-400 hover:text-white text-xl">
                        ✕
                    </button>
                </div>
                <form id="category-form" @submit.prevent="saveCategory" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Category Name *</label>
                        <input type="text" name="name" placeholder="Enter category name" required
                               class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                        <textarea name="description" placeholder="Enter category description" rows="4"
                                  class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 focus:outline-none transition-colors resize-none"></textarea>
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="showCategoryForm = false; resetCategoryForm()"
                                class="px-5 py-2.5 border border-gray-700 text-gray-300 hover:text-white hover:border-gray-600 rounded-lg font-semibold transition-colors">
                            Cancel
                        </button>
                        <button type="submit" :disabled="savingCategory"
                                :class="savingCategory ? 'opacity-50 cursor-not-allowed' : ''"
                                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-colors flex items-center gap-2">
                            <span x-show="savingCategory" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></span>
                            <span x-text="savingCategory ? 'Saving...' : 'Save Category'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="showToast" 
             x-transition.opacity
             :class="toastType === 'success' ? 'bg-green-600' : 'bg-red-600'"
             class="fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-semibold flex items-center gap-3">
            <span x-text="toastType === 'success' ? '✓' : '✗'"></span>
            <span x-text="toastMessage"></span>
            <button @click="showToast = false" class="ml-4 text-white/80 hover:text-white">✕</button>
        </div>
    </div>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        function dashboard() {
            return {
                activeTab: 'stats',
                showProductForm: false,
                showCategoryForm: false,
                showToast: false,
                toastMessage: '',
                toastType: 'success',
                loadingProducts: false,
                loadingCategories: false,
                loadingTransactions: false,
                loadingUsers: false,
                savingProduct: false,
                savingCategory: false,
                productImagePreview: null,
                
                init() {
                    this.loadStats();
                    this.loadProducts();
                    this.loadCategories();
                    this.loadTransactions();
                    this.loadUsers();
                    this.loadCategoryOptions();
                },
                
                async loadStats() {},
                
                async loadProducts() {
                    this.loadingProducts = true;
                    try {
                        const response = await fetch('{{ route("admin.ajax.products") }}');
                        const data = await response.json();
                        
                        if (data.success) {
                            this.renderProducts(data.data);
                        } else {
                            this.showToastMessage('Error loading products', 'error');
                        }
                    } catch (error) {
                        console.error('Error loading products:', error);
                        this.showToastMessage('Failed to load products', 'error');
                    } finally {
                        this.loadingProducts = false;
                    }
                },
                
                async loadCategories() {
                    this.loadingCategories = true;
                    try {
                        const response = await fetch('{{ route("admin.ajax.categories") }}');
                        const data = await response.json();
                        
                        if (data.success) {
                            this.renderCategories(data.data);
                        } else {
                            this.showToastMessage('Error loading categories', 'error');
                        }
                    } catch (error) {
                        console.error('Error loading categories:', error);
                        this.showToastMessage('Failed to load categories', 'error');
                    } finally {
                        this.loadingCategories = false;
                    }
                },
                
                async loadTransactions() {
                    this.loadingTransactions = true;
                    try {
                        const response = await fetch('{{ route("admin.ajax.transactions") }}');
                        const data = await response.json();
                        
                        if (data.success) {
                            this.renderTransactions(data.data);
                        } else {
                            this.showToastMessage('Error loading transactions', 'error');
                        }
                    } catch (error) {
                        console.error('Error loading transactions:', error);
                        this.showToastMessage('Failed to load transactions', 'error');
                    } finally {
                        this.loadingTransactions = false;
                    }
                },
                
                async loadUsers() {
                    this.loadingUsers = true;
                    try {
                        const response = await fetch('{{ route("admin.ajax.users") }}');
                        const data = await response.json();
                        
                        if (data.success) {
                            this.renderUsers(data.data);
                        } else {
                            this.showToastMessage('Error loading users', 'error');
                        }
                    } catch (error) {
                        console.error('Error loading users:', error);
                        this.showToastMessage('Failed to load users', 'error');
                    } finally {
                        this.loadingUsers = false;
                    }
                },
                
                async loadCategoryOptions() {
                    try {
                        const response = await fetch('{{ route("admin.ajax.categories") }}');
                        const data = await response.json();
                        const select = document.querySelector('select[name="category_id"]');
                        if (select && data.success) {
                            select.innerHTML = '<option value="">Select Category</option>' + 
                                data.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
                        }
                    } catch (error) {
                        console.error('Error loading category options:', error);
                    }
                },
                
                renderProducts(products) {
                    const tbody = document.getElementById('products-list');
                    if (!tbody) return;
                    
                    tbody.innerHTML = products.map(product => `
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors">
                            <td class="py-4 px-6">
                                ${product.image ? 
                                    `<img src="{{ asset('storage') }}/${product.image}" 
                                          alt="${product.name}"
                                          class="w-16 h-16 object-cover rounded-lg">` :
                                    `<div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center">
                                        <span class="text-gray-500">📦</span>
                                     </div>`
                                }
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium">${product.name}</div>
                                ${product.description ? 
                                    `<div class="text-sm text-gray-400 mt-1">${product.description.substring(0, 50)}...</div>` : 
                                    ''
                                }
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm">
                                    ${product.category?.name || 'Uncategorized'}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-bold text-green-400">
                                $${parseFloat(product.price).toFixed(2)}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 ${product.stock > 10 ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'} rounded-full text-sm">
                                    ${product.stock} units
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex gap-2">
                                    <button @click="editProduct(${product.id})" 
                                            class="p-2 text-yellow-400 hover:text-yellow-300 hover:bg-yellow-500/10 rounded-lg transition-colors">
                                        ✏️ Edit
                                    </button>
                                    <button @click="deleteProduct(${product.id}, '${product.name}')" 
                                            class="p-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition-colors">
                                        🗑️ Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('');
                },
                
                renderCategories(categories) {
                    const tbody = document.getElementById('categories-list');
                    if (!tbody) return;
                    
                    tbody.innerHTML = categories.map(category => `
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-gray-400">#${category.id}</td>
                            <td class="py-4 px-6 font-medium">${category.name}</td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 bg-purple-500/20 text-purple-300 rounded-full text-sm">
                                    ${category.products_count || 0} products
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex gap-2">
                                    <button @click="editCategory(${category.id})" 
                                            class="p-2 text-yellow-400 hover:text-yellow-300 hover:bg-yellow-500/10 rounded-lg transition-colors">
                                        ✏️ Edit
                                    </button>
                                    <button @click="deleteCategory(${category.id}, '${category.name}')" 
                                            class="p-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition-colors">
                                        🗑️ Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('');
                },
                
                renderTransactions(transactions) {
                    const tbody = document.getElementById('transactions-list');
                    if (!tbody) return;
                    
                    tbody.innerHTML = transactions.map(transaction => `
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-gray-400">
                                #TRX-${String(transaction.id).padStart(6, '0')}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium">${transaction.user_name || 'Guest'}</div>
                                <div class="text-sm text-gray-400">${transaction.user_email || ''}</div>
                            </td>
                            <td class="py-4 px-6 text-gray-400">
                                ${new Date(transaction.created_at).toLocaleDateString()}
                            </td>
                            <td class="py-4 px-6 font-bold text-green-400">
                                $${transaction.total_price}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-sm">
                                    Completed
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <button onclick="viewTransaction(${transaction.id})" 
                                        class="p-2 text-blue-400 hover:text-blue-300 hover:bg-blue-500/10 rounded-lg transition-colors">
                                    👁️ View
                                </button>
                            </td>
                        </tr>
                    `).join('');
                },
                
                renderUsers(users) {
                    const tbody = document.getElementById('users-list');
                    if (!tbody) return;
                    
                    tbody.innerHTML = users.map(user => `
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition-colors">
                            <td class="py-4 px-6 font-mono text-gray-400">#${user.id}</td>
                            <td class="py-4 px-6 font-medium">${user.name}</td>
                            <td class="py-4 px-6 text-gray-400">${user.email}</td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 ${user.role === 'admin' ? 'bg-purple-500/20 text-purple-300' : 'bg-gray-500/20 text-gray-300'} rounded-full text-sm">
                                    ${user.role}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-gray-400">
                                ${new Date(user.created_at).toLocaleDateString()}
                            </td>
                        </tr>
                    `).join('');
                },
                
                async saveProduct() {
                    this.savingProduct = true;
                    const form = document.getElementById('product-form');
                    const formData = new FormData(form);
                    
                    // Debug: Log form data
                    for (let pair of formData.entries()) {
                        console.log(pair[0] + ': ' + pair[1]);
                    }
                    
                    try {
                        const response = await fetch('{{ route("admin.ajax.products.store") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                // JANGAN set Content-Type untuk FormData, browser akan otomatis set
                                // 'Content-Type': 'multipart/form-data'
                            },
                            body: formData
                        });
                        
                        const data = await response.json();
                        console.log('Response:', data);
                        
                        if (response.ok && data.success) {
                            this.showProductForm = false;
                            this.resetProductForm();
                            this.loadProducts();
                            this.showToastMessage('Product added successfully!', 'success');
                        } else {
                            this.showToastMessage(data.message || 'Failed to add product', 'error');
                        }
                    } catch (error) {
                        console.error('Error saving product:', error);
                        this.showToastMessage('Failed to save product: ' + error.message, 'error');
                    } finally {
                        this.savingProduct = false;
                    }
                },
                
                async saveCategory() {
                    this.savingCategory = true;
                    const form = document.getElementById('category-form');
                    const formData = new FormData(form);
                    
                    try {
                        const response = await fetch('{{ route("admin.ajax.categories.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(Object.fromEntries(formData))
                        });
                        
                        const data = await response.json();
                        
                        if (response.ok && data.success) {
                            this.showCategoryForm = false;
                            this.resetCategoryForm();
                            this.loadCategories();
                            this.loadCategoryOptions();
                            this.showToastMessage('Category added successfully!', 'success');
                        } else {
                            this.showToastMessage(data.message || 'Failed to add category', 'error');
                        }
                    } catch (error) {
                        console.error('Error saving category:', error);
                        this.showToastMessage('Failed to save category', 'error');
                    } finally {
                        this.savingCategory = false;
                    }
                },
                
                async deleteProduct(id, name) {
                    if (!confirm(`Are you sure you want to delete "${name}"?`)) return;
                    
                    try {
                        const response = await fetch(`/admin/products/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            this.loadProducts();
                            this.showToastMessage('Product deleted successfully!', 'success');
                        } else {
                            this.showToastMessage('Failed to delete product', 'error');
                        }
                    } catch (error) {
                        console.error('Error deleting product:', error);
                        this.showToastMessage('Failed to delete product', 'error');
                    }
                },
                
                async deleteCategory(id, name) {
                    if (!confirm(`Are you sure you want to delete "${name}"?`)) return;
                    
                    try {
                        const response = await fetch(`/admin/categories/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            this.loadCategories();
                            this.loadCategoryOptions();
                            this.showToastMessage('Category deleted successfully!', 'success');
                        } else {
                            this.showToastMessage('Failed to delete category', 'error');
                        }
                    } catch (error) {
                        console.error('Error deleting category:', error);
                        this.showToastMessage('Failed to delete category', 'error');
                    }
                },
                
                previewProductImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.productImagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },
                
                resetProductForm() {
                    const form = document.getElementById('product-form');
                    if (form) form.reset();
                    this.productImagePreview = null;
                },
                
                resetCategoryForm() {
                    const form = document.getElementById('category-form');
                    if (form) form.reset();
                },
                
                showToastMessage(message, type = 'success') {
                    this.toastMessage = message;
                    this.toastType = type;
                    this.showToast = true;
                    
                    setTimeout(() => {
                        this.showToast = false;
                    }, 3000);
                },
                
                editProduct(id) {
                    alert(`Edit product #${id} - Feature coming soon!`);
                },
                
                editCategory(id) {
                    alert(`Edit category #${id} - Feature coming soon!`);
                }
            };
        }

        function viewTransaction(id) {
            window.location.href = `/transactions/${id}`;
        }
    </script>
</body>
</html>
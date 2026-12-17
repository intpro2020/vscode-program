<?php
// LCA FAMILY EXPENSES TRACKER - PHP + MySQL (Philippine Peso ₱ Edition)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LCA FAMILY EXPENSES TRACKER</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            pageBg: '#dde1e7',
            obsidian: '#0a0d12',
            charcoal: '#121721',
            slateDark: '#1a2230',
            skyAccent: '#7dd3fc',
            darkGreen: '#064e3b',
            emeraldAccent: '#10b981',
            crimsonAccent: '#ef4444',
          }
        }
      }
    };
  </script>
</head>
<body class="bg-[#dce0e6] text-white font-sans min-h-screen antialiased selection:bg-emerald-500 selection:text-black">

  <!-- Main Framed Container with Structural Boundaries -->
  <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    
    <!-- Outer Structural Boundary Frame -->
    <div class="bg-[#090c10] border-4 border-[#1e293b] rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.45)] overflow-hidden">
      
      <!-- Top Accent Bar (Light Blue, Dark Green, Emerald, Red) -->
      <div class="h-2.5 w-full flex">
        <div class="w-1/3 bg-[#38bdf8]"></div>
        <div class="w-1/3 bg-[#065f46]"></div>
        <div class="w-1/6 bg-[#10b981]"></div>
        <div class="w-1/6 bg-[#dc2626]"></div>
      </div>

      <!-- HEADER SECTION -->
      <header class="bg-[#0f141d] border-b-2 border-[#38bdf8]/40 px-5 sm:px-8 py-6 sm:py-8 relative">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#064e3b]/80 border border-[#10b981]/50 text-[#6ee7b7] text-xs font-bold tracking-wider uppercase mb-3">
              <span class="w-2 h-2 rounded-full bg-[#10b981] animate-pulse"></span>
              Household Financial Command Center • PHP (₱)
            </div>
            
            <!-- JS Animated Title Container -->
            <h1 id="animated-title" aria-label="LCA FAMILY EXPENSES TRACKER" class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white flex flex-wrap gap-x-3 gap-y-1 cursor-pointer select-none">
              <!-- Populated dynamically via JavaScript for letter-by-letter staggered transitions -->
            </h1>
            <p class="text-[#93c5fd] text-xs sm:text-sm mt-2 font-medium">
              Track daily household spending in Philippine Pesos (₱), monitor category budgets, and maintain complete financial clarity.
            </p>
          </div>

          <!-- Header Quick Status & Controls -->
          <div class="flex flex-wrap items-center gap-3">
            <button id="replay-title-btn" type="button" class="px-3.5 py-2.5 rounded-xl bg-[#162032] hover:bg-[#1e2d47] text-[#7dd3fc] border border-[#38bdf8]/40 text-xs font-semibold transition-all duration-200 flex items-center gap-2 shadow-sm active:scale-95">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              Animate Title
            </button>
            <button id="seed-demo-btn" type="button" class="px-3.5 py-2.5 rounded-xl bg-[#064e3b] hover:bg-[#047857] text-white border border-[#10b981]/50 text-xs font-semibold transition-all duration-200 flex items-center gap-2 shadow-sm active:scale-95">
              <svg class="w-4 h-4 text-[#6ee7b7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Add Sample Data
            </button>
          </div>
        </div>
      </header>

      <!-- MAIN WORKSPACE GRID -->
      <main class="p-4 sm:p-8 space-y-8 bg-[#0b0f17]">

        <!-- Notification Banner (Replaces alert/confirm) -->
        <div id="toast-container" class="hidden transition-all duration-300 transform">
          <div id="toast-box" class="rounded-xl border-2 px-4 py-3 flex items-center justify-between gap-3 shadow-lg">
            <div class="flex items-center gap-2.5">
              <span id="toast-icon" class="w-2.5 h-2.5 rounded-full"></span>
              <p id="toast-message" class="text-sm font-semibold"></p>
            </div>
            <button id="toast-close" type="button" class="text-xs uppercase tracking-wider font-bold opacity-80 hover:opacity-100 px-2 py-1 rounded">
              Dismiss
            </button>
          </div>
        </div>

        <!-- TOP ROW: ADD EXPENSE FORM + SUMMARY OVERVIEW -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
          
          <!-- LEFT COLUMN (5 cols): ADD EXPENSE CARD -->
          <section class="lg:col-span-5 bg-[#121824] border-2 border-[#38bdf8]/40 rounded-2xl p-5 sm:p-6 shadow-xl flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between pb-4 mb-5 border-b border-[#273549]">
                <div class="flex items-center gap-2.5">
                  <div class="w-9 h-9 rounded-xl bg-[#064e3b] border border-[#10b981] flex items-center justify-center text-[#6ee7b7]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                  </div>
                  <div>
                    <h2 class="text-lg font-bold text-white tracking-tight">Record New Expense</h2>
                    <p class="text-xs text-[#7dd3fc]">Enter transaction details in Pesos (₱)</p>
                  </div>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-[#0a0d12] border border-[#38bdf8]/30 text-[11px] font-semibold text-[#7dd3fc]">
                  MYSQL SYNCED
                </span>
              </div>

              <form id="expense-form" class="space-y-4" novalidate>
                <!-- Description Input -->
                <div>
                  <label for="expense-desc" class="block text-xs font-bold uppercase tracking-wider text-[#bae6fd] mb-1.5">
                    Description / Item <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                  </label>
                  <input
                    type="text"
                    id="expense-desc"
                    name="description"
                    placeholder="e.g., Public Market Groceries, Electric Bill, Tricycle..."
                    maxlength="100"
                    class="w-full rounded-xl bg-[#090c12] border-2 border-[#2a3950] focus:border-[#38bdf8] focus:ring-2 focus:ring-[#38bdf8]/20 text-white placeholder-slate-500 px-3.5 py-2.5 text-sm outline-none transition-all"
                  />
                </div>

                <!-- Amount & Category Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <!-- Amount -->
                  <div>
                    <label for="expense-amount" class="block text-xs font-bold uppercase tracking-wider text-[#bae6fd] mb-1.5">
                      Amount (₱) <span class="text-[#ef4444]">*</span>
                    </label>
                    <div class="relative">
                      <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#10b981] font-bold text-sm pointer-events-none">₱</span>
                      <input
                        type="number"
                        id="expense-amount"
                        name="amount"
                        step="0.01"
                        min="0.01"
                        required
                        placeholder="0.00"
                        class="w-full rounded-xl bg-[#090c12] border-2 border-[#2a3950] focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 text-white placeholder-slate-500 pl-8 pr-3.5 py-2.5 text-sm font-semibold outline-none transition-all"
                      />
                    </div>
                  </div>

                  <!-- Category -->
                  <div>
                    <label for="expense-category" class="block text-xs font-bold uppercase tracking-wider text-[#bae6fd] mb-1.5">
                      Category <span class="text-[#ef4444]">*</span>
                    </label>
                    <select
                      id="expense-category"
                      name="category"
                      required
                      class="w-full rounded-xl bg-[#090c12] border-2 border-[#2a3950] focus:border-[#38bdf8] focus:ring-2 focus:ring-[#38bdf8]/20 text-white px-3.5 py-2.5 text-sm font-medium outline-none transition-all cursor-pointer"
                    >
                      <option value="food">🍔 Food</option>
                      <option value="transport">🚗 Transport</option>
                      <option value="entertainment">🎬 Entertainment</option>
                      <option value="bills">🧾 Bills</option>
                      <option value="other">📦 Other</option>
                    </select>
                  </div>
                </div>

                <!-- Date Input -->
                <div>
                  <label for="expense-date" class="block text-xs font-bold uppercase tracking-wider text-[#bae6fd] mb-1.5">
                    Transaction Date <span class="text-[#ef4444]">*</span>
                  </label>
                  <input
                    type="date"
                    id="expense-date"
                    name="date"
                    required
                    class="w-full rounded-xl bg-[#090c12] border-2 border-[#2a3950] focus:border-[#38bdf8] focus:ring-2 focus:ring-[#38bdf8]/20 text-white px-3.5 py-2.5 text-sm font-medium outline-none transition-all [color-scheme:dark]"
                  />
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                  <button
                    type="submit"
                    id="submit-expense-btn"
                    class="w-full py-3 px-5 rounded-xl bg-gradient-to-r from-[#065f46] via-[#047857] to-[#10b981] hover:from-[#047857] hover:to-[#34d399] text-white font-extrabold text-sm tracking-wide uppercase border-2 border-[#34d399]/50 shadow-[0_6px_20px_rgba(16,185,129,0.3)] transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.99]"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>Add Family Expense</span>
                  </button>
                </div>
              </form>
            </div>

            <!-- Subtle Info Footer inside Form Card -->
            <div class="mt-5 pt-3 border-t border-[#222f42] flex items-center justify-between text-xs text-slate-400">
              <span>Currency: <strong class="text-[#10b981]">Philippine Peso (PHP)</strong></span>
              <span id="entry-count-badge" class="px-2 py-0.5 rounded bg-[#1a2436] text-white font-semibold">0 Entries</span>
            </div>
          </section>

          <!-- RIGHT COLUMN (7 cols): SUMMARY & CATEGORY BREAKDOWN -->
          <section class="lg:col-span-7 bg-[#121824] border-2 border-[#10b981]/50 rounded-2xl p-5 sm:p-6 shadow-xl flex flex-col justify-between">
            <div>
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-5 border-b border-[#273549]">
                <div class="flex items-center gap-2.5">
                  <div class="w-9 h-9 rounded-xl bg-[#0c2d48] border border-[#38bdf8] flex items-center justify-center text-[#7dd3fc]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                  </div>
                  <div>
                    <h2 class="text-lg font-bold text-white tracking-tight">Financial Summary & Breakdown</h2>
                    <p class="text-xs text-[#6ee7b7]">Real-time expenditure analytics by category (₱)</p>
                  </div>
                </div>

                <!-- Highest Spending Category Pill -->
                <div id="top-category-pill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#090c12] border border-[#38bdf8]/40 text-xs text-[#bae6fd]">
                  <span class="text-slate-400">Top Category:</span>
                  <strong id="top-category-name" class="text-white">None</strong>
                </div>
              </div>

              <!-- Total Spent Highlight Banner -->
              <div class="bg-gradient-to-br from-[#064e3b] via-[#091e1a] to-[#0c131d] border-2 border-[#10b981] rounded-2xl p-5 mb-6 shadow-inner relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 relative z-10">
                  <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[#6ee7b7] block mb-1">
                      Total Family Spent
                    </span>
                    <div class="flex items-baseline gap-2">
                      <span id="total-spent-display" class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight">
                        ₱0.00
                      </span>
                    </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3 sm:text-right">
                    <div class="bg-[#090c12]/80 border border-[#38bdf8]/30 rounded-xl px-3.5 py-2">
                      <span class="block text-[10px] uppercase tracking-wider text-[#7dd3fc] font-bold">Transactions</span>
                      <span id="summary-tx-count" class="text-lg font-extrabold text-white">0</span>
                    </div>
                    <div class="bg-[#090c12]/80 border border-[#10b981]/30 rounded-xl px-3.5 py-2">
                      <span class="block text-[10px] uppercase tracking-wider text-[#6ee7b7] font-bold">Avg / Expense</span>
                      <span id="summary-avg-spent" class="text-lg font-extrabold text-white">₱0.00</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Category Breakdown Bars -->
              <div class="space-y-3.5" id="category-breakdown-list">
                <!-- Dynamically rendered category rows -->
              </div>
            </div>
          </section>
        </div>

        <!-- BOTTOM SECTION: EXPENSE LEDGER TABLE -->
        <section class="bg-[#121824] border-2 border-[#38bdf8]/40 rounded-2xl shadow-xl overflow-hidden">
          <!-- Table Header Controls -->
          <div class="p-5 sm:p-6 border-b-2 border-[#273549] bg-[#0f1520] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl bg-[#1e293b] border border-[#7dd3fc]/50 flex items-center justify-center text-[#7dd3fc]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <h2 class="text-lg font-bold text-white tracking-tight">Family Expense Ledger</h2>
                <p class="text-xs text-[#93c5fd]">Detailed log of all recorded expenses in Philippine Pesos</p>
              </div>
            </div>

            <!-- Filter & Clear Controls -->
            <div class="flex flex-wrap items-center gap-3">
              <!-- Category Filter -->
              <div class="flex items-center gap-2">
                <label for="filter-category" class="text-xs font-bold uppercase tracking-wider text-[#bae6fd]">Filter:</label>
                <select
                  id="filter-category"
                  class="rounded-xl bg-[#090c12] border border-[#38bdf8]/40 text-white text-xs font-semibold px-3 py-2 outline-none focus:border-[#10b981] cursor-pointer"
                >
                  <option value="all">All Categories</option>
                  <option value="food">🍔 Food</option>
                  <option value="transport">🚗 Transport</option>
                  <option value="entertainment">🎬 Entertainment</option>
                  <option value="bills">🧾 Bills</option>
                  <option value="other">📦 Other</option>
                </select>
              </div>

              <!-- Two-Step Clear All Button -->
              <button
                id="clear-all-btn"
                type="button"
                data-confirm="false"
                class="px-3.5 py-2 rounded-xl bg-[#450a0a] hover:bg-[#7f1d1d] text-[#fca5a5] hover:text-white border border-[#ef4444]/60 text-xs font-bold uppercase tracking-wider transition-all duration-200 flex items-center gap-1.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span id="clear-all-label">Clear All</span>
              </button>
            </div>
          </div>

          <!-- Responsive Table Container -->
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-[#090c12] border-b-2 border-[#273549] text-[#7dd3fc] text-xs font-extrabold uppercase tracking-wider">
                  <th class="py-3.5 px-4 sm:px-6">Date</th>
                  <th class="py-3.5 px-4 sm:px-6">Description</th>
                  <th class="py-3.5 px-4 sm:px-6">Category</th>
                  <th class="py-3.5 px-4 sm:px-6 text-right">Amount (₱)</th>
                  <th class="py-3.5 px-4 sm:px-6 text-center">Action</th>
                </tr>
              </thead>
              <tbody id="expense-table-body" class="divide-y divide-[#1f293a] text-sm">
                <!-- Rows dynamically rendered by JS -->
              </tbody>
            </table>
          </div>

          <!-- Empty State Message -->
          <div id="empty-state" class="hidden py-12 px-6 text-center bg-[#0d121c]">
            <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-[#162032] border border-[#38bdf8]/40 flex items-center justify-center text-[#7dd3fc]">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
              </svg>
            </div>
            <h3 class="text-base font-bold text-white mb-1">No Expenses Recorded Yet</h3>
            <p class="text-xs text-slate-400 max-w-md mx-auto">
              Use the <span class="text-[#10b981] font-semibold">Record New Expense</span> form above to log your first family expense in Pesos (₱), or click <span class="text-[#7dd3fc] font-semibold">Add Sample Data</span> to test the tracker.
            </p>
          </div>
        </section>

      </main>

      <!-- FOOTER -->
      <footer class="bg-[#090c10] border-t-2 border-[#1e293b] px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
        <div class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-[#38bdf8]"></span>
          <span class="font-bold text-white tracking-wide">LCA FAMILY EXPENSES TRACKER</span>
        </div>
        <div>
          MySQL Database Storage Active • Philippine Peso (₱) Format
        </div>
      </footer>
    </div>
  </div>

  <!-- APPLICATION LOGIC & JS ANIMATIONS -->
  <script>
    (function () {
      'use strict';

      // =========================================================================
      // 1. CONFIGURATION & CATEGORY METADATA
      // =========================================================================
      const API_URL = 'api.php';
      const TITLE_TEXT = 'LCA FAMILY EXPENSES TRACKER';

      const CATEGORIES = {
        food: {
          label: 'Food',
          icon: '🍔',
          badgeBg: 'bg-[#064e3b]/80',
          badgeBorder: 'border-[#10b981]/60',
          badgeText: 'text-[#6ee7b7]',
          barColor: 'bg-[#10b981]'
        },
        transport: {
          label: 'Transport',
          icon: '🚗',
          badgeBg: 'bg-[#0c4a6e]/80',
          badgeBorder: 'border-[#38bdf8]/60',
          badgeText: 'text-[#7dd3fc]',
          barColor: 'bg-[#38bdf8]'
        },
        entertainment: {
          label: 'Entertainment',
          icon: '🎬',
          badgeBg: 'bg-[#1e293b]',
          badgeBorder: 'border-[#93c5fd]/60',
          badgeText: 'text-[#bae6fd]',
          barColor: 'bg-[#60a5fa]'
        },
        bills: {
          label: 'Bills',
          icon: '🧾',
          badgeBg: 'bg-[#450a0a]/80',
          badgeBorder: 'border-[#ef4444]/60',
          badgeText: 'text-[#fca5a5]',
          barColor: 'bg-[#ef4444]'
        },
        other: {
          label: 'Other',
          icon: '📦',
          badgeBg: 'bg-[#18181b]',
          badgeBorder: 'border-slate-500/60',
          badgeText: 'text-slate-200',
          barColor: 'bg-slate-300'
        }
      };

      // =========================================================================
      // 2. STATE MANAGEMENT
      // =========================================================================
      let expenses = [];
      let currentFilter = 'all';
      let displayedTotal = 0;
      let totalAnimFrame = null;
      let titleWaveInterval = null;
      let clearConfirmTimeout = null;
      let toastTimeout = null;

      // =========================================================================
      // 3. DOM ELEMENT REFERENCES
      // =========================================================================
      const titleEl = document.getElementById('animated-title');
      const replayTitleBtn = document.getElementById('replay-title-btn');
      const seedDemoBtn = document.getElementById('seed-demo-btn');

      const expenseForm = document.getElementById('expense-form');
      const descInput = document.getElementById('expense-desc');
      const amountInput = document.getElementById('expense-amount');
      const categoryInput = document.getElementById('expense-category');
      const dateInput = document.getElementById('expense-date');

      const totalSpentDisplay = document.getElementById('total-spent-display');
      const summaryTxCount = document.getElementById('summary-tx-count');
      const summaryAvgSpent = document.getElementById('summary-avg-spent');
      const topCategoryName = document.getElementById('top-category-name');
      const categoryBreakdownList = document.getElementById('category-breakdown-list');
      const entryCountBadge = document.getElementById('entry-count-badge');

      const filterCategorySelect = document.getElementById('filter-category');
      const clearAllBtn = document.getElementById('clear-all-btn');
      const clearAllLabel = document.getElementById('clear-all-label');
      const expenseTableBody = document.getElementById('expense-table-body');
      const emptyState = document.getElementById('empty-state');

      const toastContainer = document.getElementById('toast-container');
      const toastBox = document.getElementById('toast-box');
      const toastIcon = document.getElementById('toast-icon');
      const toastMessage = document.getElementById('toast-message');
      const toastClose = document.getElementById('toast-close');

      // =========================================================================
      // 4. JAVASCRIPT TITLE TEXT EFFECTS & TRANSITIONS
      // =========================================================================
      function buildAnimatedTitle() {
        titleEl.innerHTML = '';
        const words = TITLE_TEXT.split(' ');
        let globalCharIndex = 0;

        words.forEach((word, wordIdx) => {
          const wordSpan = document.createElement('span');
          wordSpan.className = 'inline-flex whitespace-nowrap';

          for (let i = 0; i < word.length; i++) {
            const charSpan = document.createElement('span');
            charSpan.textContent = word[i];
            charSpan.dataset.index = globalCharIndex;

            charSpan.style.display = 'inline-block';
            charSpan.style.opacity = '0';
            charSpan.style.transform = 'translateY(18px) scale(0.85)';
            charSpan.style.transition = 'transform 450ms cubic-bezier(0.22, 1, 0.36, 1), opacity 400ms ease, color 350ms ease, text-shadow 350ms ease';

            if (wordIdx === 0) {
              charSpan.style.color = '#7dd3fc';
            } else {
              charSpan.style.color = '#ffffff';
            }

            charSpan.addEventListener('mouseenter', () => {
              charSpan.style.transform = 'translateY(-5px) scale(1.15)';
              charSpan.style.color = '#10b981';
              charSpan.style.textShadow = '0 0 14px rgba(16, 185, 129, 0.85)';
            });

            charSpan.addEventListener('mouseleave', () => {
              charSpan.style.transform = 'translateY(0) scale(1)';
              charSpan.style.color = wordIdx === 0 ? '#7dd3fc' : '#ffffff';
              charSpan.style.textShadow = 'none';
            });

            wordSpan.appendChild(charSpan);
            globalCharIndex++;
          }

          titleEl.appendChild(wordSpan);
        });
      }

      function triggerTitleEntrance() {
        const chars = titleEl.querySelectorAll('span[data-index]');
        chars.forEach((char) => {
          char.style.opacity = '0';
          char.style.transform = 'translateY(18px) scale(0.85)';
        });

        void titleEl.offsetWidth;

        chars.forEach((char, idx) => {
          setTimeout(() => {
            char.style.opacity = '1';
            char.style.transform = 'translateY(0) scale(1)';
            char.style.textShadow = '0 0 16px rgba(56, 189, 248, 0.65)';

            setTimeout(() => {
              char.style.textShadow = 'none';
            }, 350);
          }, idx * 38);
        });
      }

      function startPeriodicTitleShimmer() {
        if (titleWaveInterval) clearInterval(titleWaveInterval);
        titleWaveInterval = setInterval(() => {
          const chars = titleEl.querySelectorAll('span[data-index]');
          chars.forEach((char, idx) => {
            const isFirstWord = idx < 3;
            setTimeout(() => {
              char.style.transform = 'translateY(-3px)';
              char.style.color = isFirstWord ? '#34d399' : '#7dd3fc';
              char.style.textShadow = '0 0 12px rgba(125, 211, 252, 0.6)';

              setTimeout(() => {
                char.style.transform = 'translateY(0)';
                char.style.color = isFirstWord ? '#7dd3fc' : '#ffffff';
                char.style.textShadow = 'none';
              }, 300);
            }, idx * 30);
          });
        }, 6500);
      }

      // =========================================================================
      // 5. NOTIFICATION BANNER (NON-BLOCKING UI FEEDBACK)
      // =========================================================================
      function showToast(message, type = 'success') {
        if (toastTimeout) clearTimeout(toastTimeout);

        toastMessage.textContent = message;
        toastContainer.classList.remove('hidden');

        if (type === 'success') {
          toastBox.className = 'rounded-xl border-2 border-[#10b981] bg-[#064e3b] text-white px-4 py-3 flex items-center justify-between gap-3 shadow-lg';
          toastIcon.className = 'w-2.5 h-2.5 rounded-full bg-[#34d399] animate-ping';
        } else if (type === 'danger') {
          toastBox.className = 'rounded-xl border-2 border-[#ef4444] bg-[#450a0a] text-white px-4 py-3 flex items-center justify-between gap-3 shadow-lg';
          toastIcon.className = 'w-2.5 h-2.5 rounded-full bg-[#f87171]';
        } else {
          toastBox.className = 'rounded-xl border-2 border-[#38bdf8] bg-[#0c4a6e] text-white px-4 py-3 flex items-center justify-between gap-3 shadow-lg';
          toastIcon.className = 'w-2.5 h-2.5 rounded-full bg-[#7dd3fc]';
        }

        toastTimeout = setTimeout(() => {
          toastContainer.classList.add('hidden');
        }, 4000);
      }

      toastClose.addEventListener('click', () => {
        toastContainer.classList.add('hidden');
      });

      // =========================================================================
      // 6. DATABASE API & PHILIPPINE PESO FORMATTING HELPERS
      // =========================================================================
      async function apiRequest(action = '', method = 'GET', payload = null) {
        const url = action ? `${API_URL}?action=${encodeURIComponent(action)}` : API_URL;
        const options = {
          method,
          headers: { 'Accept': 'application/json' }
        };

        if (payload !== null) {
          options.headers['Content-Type'] = 'application/json';
          options.body = JSON.stringify(payload);
        }

        const response = await fetch(url, options);
        const data = await response.json();

        if (!response.ok || !data.success) {
          throw new Error(data.error || 'Database request failed.');
        }

        return data;
      }

      async function loadExpensesFromDB(highlightId = null) {
        try {
          const data = await apiRequest('', 'GET');
          expenses = Array.isArray(data.expenses) ? data.expenses : [];
          refreshUI(highlightId);
        } catch (err) {
          console.error('Failed to load expenses from database:', err);
          showToast(err.message || 'Could not connect to MySQL database.', 'danger');
          expenses = [];
          refreshUI();
        }
      }

      // Format strictly in Philippine Peso (₱1,234.56)
      function formatPeso(value) {
        const num = Number(value) || 0;
        const formatted = new Intl.NumberFormat('en-PH', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        }).format(num);
        return `₱${formatted}`;
      }

      function formatDisplayDate(isoDateStr) {
        if (!isoDateStr) return '—';
        const parts = isoDateStr.split('-');
        if (parts.length !== 3) return isoDateStr;
        const dateObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        return dateObj.toLocaleDateString('en-US', {
          month: 'short',
          day: 'numeric',
          year: 'numeric'
        });
      }

      function setDefaultDateToday() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        dateInput.value = `${year}-${month}-${day}`;
      }

      // =========================================================================
      // 7. ANIMATED COUNTER FOR TOTAL SPENT
      // =========================================================================
      function animateTotalCounter(targetAmount) {
        if (totalAnimFrame) cancelAnimationFrame(totalAnimFrame);

        const startAmount = displayedTotal;
        const difference = targetAmount - startAmount;
        const duration = 450;
        const startTime = performance.now();

        function step(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          const ease = 1 - Math.pow(1 - progress, 3);
          const currentVal = startAmount + difference * ease;

          totalSpentDisplay.textContent = formatPeso(currentVal);

          if (progress < 1) {
            totalAnimFrame = requestAnimationFrame(step);
          } else {
            displayedTotal = targetAmount;
            totalSpentDisplay.textContent = formatPeso(targetAmount);
          }
        }

        totalAnimFrame = requestAnimationFrame(step);
      }

      // =========================================================================
      // 8. RENDER SUMMARY & CATEGORY BREAKDOWN
      // =========================================================================
      function renderSummary() {
        const total = expenses.reduce((sum, item) => sum + Number(item.amount), 0);
        const count = expenses.length;
        const average = count > 0 ? total / count : 0;

        animateTotalCounter(total);
        summaryTxCount.textContent = count;
        summaryAvgSpent.textContent = formatPeso(average);
        entryCountBadge.textContent = `${count} ${count === 1 ? 'Entry' : 'Entries'}`;

        const categoryTotals = {
          food: 0,
          transport: 0,
          entertainment: 0,
          bills: 0,
          other: 0
        };

        expenses.forEach((item) => {
          if (Object.prototype.hasOwnProperty.call(categoryTotals, item.category)) {
            categoryTotals[item.category] += Number(item.amount);
          } else {
            categoryTotals.other += Number(item.amount);
          }
        });

        let topCatKey = null;
        let topCatAmount = 0;
        Object.keys(categoryTotals).forEach((key) => {
          if (categoryTotals[key] > topCatAmount) {
            topCatAmount = categoryTotals[key];
            topCatKey = key;
          }
        });

        if (topCatKey && topCatAmount > 0) {
          topCategoryName.textContent = `${CATEGORIES[topCatKey].icon} ${CATEGORIES[topCatKey].label} (${formatPeso(topCatAmount)})`;
        } else {
          topCategoryName.textContent = 'None yet';
        }

        categoryBreakdownList.innerHTML = '';
        Object.keys(CATEGORIES).forEach((key) => {
          const meta = CATEGORIES[key];
          const amount = categoryTotals[key];
          const percentage = total > 0 ? (amount / total) * 100 : 0;

          const row = document.createElement('div');
          row.className = 'bg-[#0b0f17] border border-[#223046] rounded-xl p-3 transition-all hover:border-[#38bdf8]/50';

          row.innerHTML = `
            <div class="flex items-center justify-between text-xs sm:text-sm mb-1.5">
              <div class="flex items-center gap-2 font-bold text-white">
                <span class="text-base">${meta.icon}</span>
                <span>${meta.label}</span>
                <span class="text-[11px] font-semibold text-[#7dd3fc] bg-[#131c2b] px-2 py-0.5 rounded-md border border-[#38bdf8]/20">
                  ${percentage.toFixed(1)}%
                </span>
              </div>
              <span class="font-extrabold text-white tracking-tight">${formatPeso(amount)}</span>
            </div>
            <div class="w-full h-2.5 bg-[#162032] rounded-full overflow-hidden border border-[#273549]">
              <div class="${meta.barColor} h-full rounded-full transition-all duration-500 ease-out" style="width: ${percentage.toFixed(2)}%"></div>
            </div>
          `;

          categoryBreakdownList.appendChild(row);
        });
      }

      // =========================================================================
      // 9. RENDER EXPENSE TABLE WITH SMOOTH ROW TRANSITIONS
      // =========================================================================
      function renderTable(highlightId = null) {
        expenseTableBody.innerHTML = '';

        const sortedExpenses = [...expenses].sort((a, b) => {
          if (b.date !== a.date) return b.date.localeCompare(a.date);
          return Number(b.id) - Number(a.id);
        });

        const filteredExpenses = currentFilter === 'all'
          ? sortedExpenses
          : sortedExpenses.filter((item) => item.category === currentFilter);

        if (filteredExpenses.length === 0) {
          emptyState.classList.remove('hidden');
          return;
        } else {
          emptyState.classList.add('hidden');
        }

        filteredExpenses.forEach((expense) => {
          const meta = CATEGORIES[expense.category] || CATEGORIES.other;
          const tr = document.createElement('tr');
          tr.dataset.id = expense.id;
          tr.className = 'hover:bg-[#182234] transition-all duration-300 group';

          if (highlightId !== null && Number(expense.id) === Number(highlightId)) {
            tr.style.opacity = '0';
            tr.style.transform = 'translateX(-14px)';
            tr.style.backgroundColor = 'rgba(16, 185, 129, 0.18)';
            requestAnimationFrame(() => {
              tr.style.transition = 'opacity 400ms ease, transform 400ms ease, background-color 1200ms ease';
              tr.style.opacity = '1';
              tr.style.transform = 'translateX(0)';
              setTimeout(() => {
                tr.style.backgroundColor = '';
              }, 800);
            });
          }

          const safeDescription = expense.description && expense.description.trim() !== ''
            ? escapeHtml(expense.description)
            : `<span class="text-slate-400 italic">${meta.label} Expense</span>`;

          tr.innerHTML = `
            <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap text-xs sm:text-sm font-medium text-[#bae6fd]">
              ${formatDisplayDate(expense.date)}
            </td>
            <td class="py-3.5 px-4 sm:px-6 text-white font-semibold">
              ${safeDescription}
            </td>
            <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold border ${meta.badgeBg} ${meta.badgeBorder} ${meta.badgeText}">
                <span>${meta.icon}</span>
                <span>${meta.label}</span>
              </span>
            </td>
            <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap text-right font-extrabold text-[#34d399] text-sm sm:text-base">
              ${formatPeso(expense.amount)}
            </td>
            <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap text-center">
              <button
                type="button"
                data-delete-id="${expense.id}"
                aria-label="Delete expense"
                class="delete-expense-btn inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#450a0a] hover:bg-[#dc2626] text-[#fca5a5] hover:text-white border border-[#ef4444]/60 text-xs font-bold transition-all duration-200 shadow-sm active:scale-95"
              >
                <svg class="w-3.5 h-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>Delete</span>
              </button>
            </td>
          `;

          expenseTableBody.appendChild(tr);
        });
      }

      function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
      }

      function refreshUI(highlightId = null) {
        renderSummary();
        renderTable(highlightId);
      }

      // =========================================================================
      // 10. EVENT HANDLERS (ADD, DELETE, FILTER, CLEAR ALL, SAMPLE DATA)
      // =========================================================================
      expenseForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const rawAmount = parseFloat(amountInput.value);
        const category = categoryInput.value;
        const date = dateInput.value;
        const description = descInput.value.trim();

        if (isNaN(rawAmount) || rawAmount <= 0) {
          showToast('Please enter a valid expense amount greater than ₱0.00.', 'danger');
          amountInput.focus();
          return;
        }

        if (!date) {
          showToast('Please select a valid date for the expense.', 'danger');
          dateInput.focus();
          return;
        }

        try {
          const result = await apiRequest('add', 'POST', {
            description,
            amount: rawAmount,
            category,
            date
          });

          descInput.value = '';
          amountInput.value = '';
          setDefaultDateToday();

          await loadExpensesFromDB(result.expense.id);
          showToast(`Saved ${formatPeso(result.expense.amount)} under ${CATEGORIES[category].label} to MySQL.`, 'success');
        } catch (err) {
          showToast(err.message || 'Failed to save expense to database.', 'danger');
        }
      });

      expenseTableBody.addEventListener('click', async (e) => {
        const btn = e.target.closest('.delete-expense-btn');
        if (!btn) return;

        const idToDelete = Number(btn.dataset.deleteId);
        const rowEl = btn.closest('tr');
        btn.disabled = true;

        try {
          await apiRequest('delete', 'POST', { id: idToDelete });

          if (rowEl) {
            rowEl.style.transition = 'opacity 280ms ease, transform 280ms ease, background-color 280ms ease';
            rowEl.style.opacity = '0';
            rowEl.style.transform = 'translateX(20px)';
            rowEl.style.backgroundColor = 'rgba(239, 68, 68, 0.25)';

            setTimeout(() => {
              expenses = expenses.filter((item) => Number(item.id) !== idToDelete);
              refreshUI();
              showToast('Expense deleted from database.', 'danger');
            }, 270);
          } else {
            await loadExpensesFromDB();
            showToast('Expense deleted from database.', 'danger');
          }
        } catch (err) {
          btn.disabled = false;
          showToast(err.message || 'Failed to delete expense.', 'danger');
        }
      });

      filterCategorySelect.addEventListener('change', (e) => {
        currentFilter = e.target.value;
        renderTable();
      });

      clearAllBtn.addEventListener('click', async () => {
        if (expenses.length === 0) {
          showToast('There are no expenses to clear.', 'info');
          return;
        }

        const isArmed = clearAllBtn.dataset.confirm === 'true';

        if (!isArmed) {
          clearAllBtn.dataset.confirm = 'true';
          clearAllBtn.classList.remove('bg-[#450a0a]');
          clearAllBtn.classList.add('bg-[#dc2626]', 'text-white', 'animate-pulse');
          clearAllLabel.textContent = 'Click Again to Confirm';

          clearConfirmTimeout = setTimeout(() => {
            resetClearButton();
          }, 4000);
        } else {
          if (clearConfirmTimeout) clearTimeout(clearConfirmTimeout);
          try {
            await apiRequest('clear', 'POST');
            expenses = [];
            resetClearButton();
            refreshUI();
            showToast('All family expenses cleared from database.', 'danger');
          } catch (err) {
            resetClearButton();
            showToast(err.message || 'Failed to clear expenses.', 'danger');
          }
        }
      });

      function resetClearButton() {
        clearAllBtn.dataset.confirm = 'false';
        clearAllBtn.classList.remove('bg-[#dc2626]', 'text-white', 'animate-pulse');
        clearAllBtn.classList.add('bg-[#450a0a]');
        clearAllLabel.textContent = 'Clear All';
      }

      replayTitleBtn.addEventListener('click', () => {
        triggerTitleEntrance();
      });

      seedDemoBtn.addEventListener('click', async () => {
        const today = dateInput.value || new Date().toISOString().split('T')[0];
        try {
          const result = await apiRequest('seed', 'POST', { date: today });
          await loadExpensesFromDB(result.firstInsertedId || null);
          showToast('Saved 5 sample Peso (₱) expenses to MySQL!', 'success');
        } catch (err) {
          showToast(err.message || 'Failed to insert sample data.', 'danger');
        }
      });

      // =========================================================================
      // 11. INITIALIZATION ON DOM LOAD
      // =========================================================================
      function init() {
        buildAnimatedTitle();
        triggerTitleEntrance();
        startPeriodicTitleShimmer();
        setDefaultDateToday();
        loadExpensesFromDB();
      }

      init();
    })();
  </script>
</body>
</html>

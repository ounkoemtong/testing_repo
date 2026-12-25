import React from 'react';

const Products = () => {
  return (
    <div className="space-y-6">
      {/* Top Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-800">Products</h1>
          <p className="text-sm text-slate-500">Manage catalog items, pricing, and stock levels.</p>
        </div>
        <button className="px-4 py-2 text-sm font-medium text-white bg-[#093028] rounded-lg hover:bg-[#093028]/90 transition-colors shadow-sm self-start sm:self-auto">
          + Add Product
        </button>
      </div>

      {/* Filter & Search Bar */}
      <div className="bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div className="relative flex-1">
          <input
            type="text"
            placeholder="Search products by title, SKU..."
            className="w-full pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg outline-none focus:bg-white focus:ring-2 focus:ring-[#093028]/20 focus:border-[#093028] transition-all"
          />
          <span className="absolute left-3 top-2.5 text-slate-400 text-sm">🔍</span>
        </div>

        <div className="flex items-center gap-3">
          <select className="px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg text-slate-600 outline-none focus:ring-2 focus:ring-[#093028]/20 focus:border-[#093028]">
            <option>All Categories</option>
            <option>Apparel</option>
            <option>Electronics</option>
            <option>Accessories</option>
            <option>Footwear</option>
          </select>

          <select className="px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg text-slate-600 outline-none focus:ring-2 focus:ring-[#093028]/20 focus:border-[#093028]">
            <option>All Status</option>
            <option>In Stock</option>
            <option>Low Stock</option>
            <option>Out of Stock</option>
          </select>
        </div>
      </div>

      {/* Products Table */}
      <div className="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm text-slate-600">
            <thead className="bg-slate-50 text-xs uppercase font-semibold text-slate-400 border-b border-slate-100">
              <tr>
                <th className="px-6 py-3.5">Product</th>
                <th className="px-6 py-3.5">Category</th>
                <th className="px-6 py-3.5">SKU</th>
                <th className="px-6 py-3.5">Price</th>
                <th className="px-6 py-3.5">Inventory</th>
                <th className="px-6 py-3.5">Status</th>
                <th className="px-6 py-3.5 text-right">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {/* Row 1 */}
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-emerald-50 text-[#093028] font-bold text-xs flex items-center justify-center border border-emerald-100">
                      EP
                    </div>
                    <div>
                      <p className="font-semibold text-slate-800">Echo Pro Wireless Earbuds</p>
                      <p className="text-xs text-slate-400">Audio & Sound</p>
                    </div>
                  </div>
                </td>
                <td className="px-6 py-4">Electronics</td>
                <td className="px-6 py-4 font-mono text-xs text-slate-500">EL-4820</td>
                <td className="px-6 py-4 font-semibold text-slate-800">$129.00</td>
                <td className="px-6 py-4">84 units</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                    In Stock
                  </span>
                </td>
                <td className="px-6 py-4 text-right">
                  <button className="text-xs font-semibold text-[#093028] hover:underline mr-3">Edit</button>
                  <button className="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                </td>
              </tr>

              {/* Row 2 */}
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-amber-50 text-amber-700 font-bold text-xs flex items-center justify-center border border-amber-100">
                      LB
                    </div>
                    <div>
                      <p className="font-semibold text-slate-800">Classic Leather Backpack</p>
                      <p className="text-xs text-slate-400">Bags & Luggage</p>
                    </div>
                  </div>
                </td>
                <td className="px-6 py-4">Accessories</td>
                <td className="px-6 py-4 font-mono text-xs text-slate-500">AC-1094</td>
                <td className="px-6 py-4 font-semibold text-slate-800">$89.50</td>
                <td className="px-6 py-4">6 units</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">
                    Low Stock
                  </span>
                </td>
                <td className="px-6 py-4 text-right">
                  <button className="text-xs font-semibold text-[#093028] hover:underline mr-3">Edit</button>
                  <button className="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                </td>
              </tr>

              {/* Row 3 */}
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 font-bold text-xs flex items-center justify-center border border-slate-200">
                      MJ
                    </div>
                    <div>
                      <p className="font-semibold text-slate-800">Minimalist Denim Jacket</p>
                      <p className="text-xs text-slate-400">Outerwear</p>
                    </div>
                  </div>
                </td>
                <td className="px-6 py-4">Apparel</td>
                <td className="px-6 py-4 font-mono text-xs text-slate-500">AP-8392</td>
                <td className="px-6 py-4 font-semibold text-slate-800">$64.00</td>
                <td className="px-6 py-4">0 units</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-600">
                    Out of Stock
                  </span>
                </td>
                <td className="px-6 py-4 text-right">
                  <button className="text-xs font-semibold text-[#093028] hover:underline mr-3">Edit</button>
                  <button className="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                </td>
              </tr>

              {/* Row 4 */}
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-emerald-50 text-[#093028] font-bold text-xs flex items-center justify-center border border-emerald-100">
                      RS
                    </div>
                    <div>
                      <p className="font-semibold text-slate-800">Runner Sprint V2 Shoes</p>
                      <p className="text-xs text-slate-400">Athletic Gear</p>
                    </div>
                  </div>
                </td>
                <td className="px-6 py-4">Footwear</td>
                <td className="px-6 py-4 font-mono text-xs text-slate-500">FW-3301</td>
                <td className="px-6 py-4 font-semibold text-slate-800">$115.00</td>
                <td className="px-6 py-4">142 units</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                    In Stock
                  </span>
                </td>
                <td className="px-6 py-4 text-right">
                  <button className="text-xs font-semibold text-[#093028] hover:underline mr-3">Edit</button>
                  <button className="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        {/* Pagination Footer */}
        <div className="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
          <span>Showing <strong>1 to 4</strong> of <strong>28</strong> entries</span>
          <div className="flex items-center gap-1.5">
            <button className="px-3 py-1.5 border border-slate-200 rounded-md hover:bg-slate-50 disabled:opacity-50" disabled>
              Previous
            </button>
            <button className="px-3 py-1.5 bg-[#093028] text-white rounded-md font-medium">1</button>
            <button className="px-3 py-1.5 border border-slate-200 rounded-md hover:bg-slate-50">2</button>
            <button className="px-3 py-1.5 border border-slate-200 rounded-md hover:bg-slate-50">3</button>
            <button className="px-3 py-1.5 border border-slate-200 rounded-md hover:bg-slate-50">
              Next
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Products;
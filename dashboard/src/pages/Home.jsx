import React from 'react';

const Home = () => {
  return (
    <div className="space-y-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-800">Dashboard</h1>
          <p className="text-sm text-slate-500">Welcome back! Here is what is happening today.</p>
        </div>
        <div className="flex items-center gap-3">
          <button className="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
            Export Data
          </button>
          <button className="px-4 py-2 text-sm font-medium text-white bg-[#093028] rounded-lg hover:bg-[#093028]/90 transition-colors shadow-sm">
            + New Order
          </button>
        </div>
      </div>

      {/* KPI Metric Cards */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {/* Total Revenue */}
        <div className="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Revenue</span>
            <span className="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">
              +12.5%
            </span>
          </div>
          <p className="text-2xl font-bold text-slate-800 mt-3">$48,290.00</p>
          <p className="text-xs text-slate-400 mt-1">vs. last month ($42,920)</p>
        </div>

        {/* Total Orders */}
        <div className="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Orders</span>
            <span className="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">
              +8.2%
            </span>
          </div>
          <p className="text-2xl font-bold text-slate-800 mt-3">1,429</p>
          <p className="text-xs text-slate-400 mt-1">vs. last month (1,320)</p>
        </div>

        {/* Active Customers */}
        <div className="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Customers</span>
            <span className="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">
              +5.4%
            </span>
          </div>
          <p className="text-2xl font-bold text-slate-800 mt-3">892</p>
          <p className="text-xs text-slate-400 mt-1">vs. last month (846)</p>
        </div>

        {/* Conversion Rate */}
        <div className="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold uppercase tracking-wider text-slate-400">Conversion Rate</span>
            <span className="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-rose-50 text-rose-600">
              -1.1%
            </span>
          </div>
          <p className="text-2xl font-bold text-slate-800 mt-3">3.24%</p>
          <p className="text-xs text-slate-400 mt-1">vs. last month (3.28%)</p>
        </div>
      </div>

      {/* Analytics & Overview Section */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Main Chart / Placeholder Area */}
        <div className="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
          <div className="flex items-center justify-between mb-4">
            <h2 className="text-base font-semibold text-slate-800">Sales Analytics</h2>
            <select className="text-xs border border-slate-200 rounded-md px-2.5 py-1 text-slate-600 outline-none focus:ring-1 focus:ring-[#093028]">
              <option>Last 7 Days</option>
              <option>Last 30 Days</option>
              <option>This Year</option>
            </select>
          </div>
          
          {/* Chart placeholder container */}
          <div className="h-64 flex items-center justify-center bg-slate-50 border border-dashed border-slate-200 rounded-lg text-slate-400 text-sm">
            Revenue chart area (Ready for Recharts / Chart.js)
          </div>
        </div>

        {/* Quick Insights */}
        <div className="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex flex-col justify-between">
          <h2 className="text-base font-semibold text-slate-800 mb-4">Top Performance</h2>
          <div className="space-y-4">
            <div>
              <div className="flex justify-between text-sm font-medium text-slate-700 mb-1">
                <span>Direct Sales</span>
                <span>65%</span>
              </div>
              <div className="w-full bg-slate-100 rounded-full h-2">
                <div className="bg-[#093028] h-2 rounded-full" style={{ width: '65%' }}></div>
              </div>
            </div>

            <div>
              <div className="flex justify-between text-sm font-medium text-slate-700 mb-1">
                <span>Affiliate Referrals</span>
                <span>25%</span>
              </div>
              <div className="w-full bg-slate-100 rounded-full h-2">
                <div className="bg-emerald-600 h-2 rounded-full" style={{ width: '25%' }}></div>
              </div>
            </div>

            <div>
              <div className="flex justify-between text-sm font-medium text-slate-700 mb-1">
                <span>Organic Search</span>
                <span>10%</span>
              </div>
              <div className="w-full bg-slate-100 rounded-full h-2">
                <div className="bg-emerald-400 h-2 rounded-full" style={{ width: '10%' }}></div>
              </div>
            </div>
          </div>

          <div className="mt-6 pt-4 border-t border-slate-100">
            <button className="w-full text-center text-xs font-semibold text-[#093028] hover:underline">
              View Detailed Analytics →
            </button>
          </div>
        </div>
      </div>

      {/* Recent Orders Table */}
      <div className="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
        <div className="p-6 pb-4 border-b border-slate-100 flex items-center justify-between">
          <h2 className="text-base font-semibold text-slate-800">Recent Orders</h2>
          <button className="text-xs font-semibold text-[#093028] hover:underline">
            View All Orders
          </button>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm text-slate-600">
            <thead className="bg-slate-50 text-xs uppercase font-semibold text-slate-400 border-b border-slate-100">
              <tr>
                <th className="px-6 py-3">Order ID</th>
                <th className="px-6 py-3">Customer</th>
                <th className="px-6 py-3">Date</th>
                <th className="px-6 py-3">Amount</th>
                <th className="px-6 py-3">Status</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4 font-medium text-slate-800">#ORD-5821</td>
                <td className="px-6 py-4">Sarah Jenkins</td>
                <td className="px-6 py-4">Oct 24, 2024</td>
                <td className="px-6 py-4 font-medium text-slate-800">$240.50</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                    Completed
                  </span>
                </td>
              </tr>
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4 font-medium text-slate-800">#ORD-5820</td>
                <td className="px-6 py-4">Marcus Reed</td>
                <td className="px-6 py-4">Oct 24, 2024</td>
                <td className="px-6 py-4 font-medium text-slate-800">$89.00</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">
                    Pending
                  </span>
                </td>
              </tr>
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4 font-medium text-slate-800">#ORD-5819</td>
                <td className="px-6 py-4">Elena Rostova</td>
                <td className="px-6 py-4">Oct 23, 2024</td>
                <td className="px-6 py-4 font-medium text-slate-800">$512.20</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                    Completed
                  </span>
                </td>
              </tr>
              <tr className="hover:bg-slate-50/70 transition-colors">
                <td className="px-6 py-4 font-medium text-slate-800">#ORD-5818</td>
                <td className="px-6 py-4">David Kim</td>
                <td className="px-6 py-4">Oct 23, 2024</td>
                <td className="px-6 py-4 font-medium text-slate-800">$120.00</td>
                <td className="px-6 py-4">
                  <span className="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-600">
                    Cancelled
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
};

export default Home;
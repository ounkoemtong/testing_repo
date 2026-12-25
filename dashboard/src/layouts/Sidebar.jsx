import React from 'react';
import { NavLink, Outlet } from 'react-router-dom';

const Sidebar = () => {
  // Common styling function for active/inactive link states
  const getNavClass = ({ isActive }) =>
    `px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 ${
      isActive
        ? 'bg-emerald-600/40 text-white font-semibold shadow-sm'
        : 'text-emerald-100/70 hover:bg-white/10 hover:text-white'
    }`;

  return (
    <div className="flex min-h-screen bg-slate-50">
      {/* Left Sidebar */}
      <aside className="w-64 bg-[#093028] text-white flex flex-col p-6 shadow-lg">
        {/* Brand Logo / Title */}
        <h2 className="text-2xl font-bold tracking-wide text-white mb-8">
          Vizora
        </h2>

        {/* Navigation Links (Static - No Loops) */}
        <nav className="flex flex-col space-y-2">
          <NavLink to="/" end className={getNavClass}>
            Dashboard
          </NavLink>

          <NavLink to="/products" className={getNavClass}>
            Products
          </NavLink>

          <NavLink to="/orders" className={getNavClass}>
            Order
          </NavLink>

          <NavLink to="/customers" className={getNavClass}>
            Customer
          </NavLink>

          <NavLink to="/analytics" className={getNavClass}>
            Analytics
          </NavLink>

          <NavLink to="/settings" className={getNavClass}>
            Settings
          </NavLink>
        </nav>
      </aside>

      {/* Main Content Area */}
      <main className="flex-1 p-8 overflow-y-auto">
        <Outlet />
      </main>
    </div>
  );
};

export default Sidebar;
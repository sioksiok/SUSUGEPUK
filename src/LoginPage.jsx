import { useState, useEffect } from "react";

// Milk carton SVG component
const MilkCarton = ({ size = 80, opacity = 1, rotate = 0 }) => (
  <svg
    width={size}
    height={size * 1.3}
    viewBox="0 0 80 104"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    style={{ opacity, transform: `rotate(${rotate}deg)` }}
  >
    {/* Carton body */}
    <rect x="8" y="28" width="64" height="68" rx="4" fill="#B8E0F7" />
    {/* Top triangle fold */}
    <polygon points="8,28 40,8 72,28" fill="#7EC8E3" />
    {/* White label area */}
    <rect x="14" y="40" width="52" height="42" rx="3" fill="white" opacity="0.85" />
    {/* MILK text */}
    <text x="40" y="66" textAnchor="middle" fontFamily="Arial Black, sans-serif" fontWeight="900" fontSize="13" fill="#2196F3">MILK</text>
    {/* Decorative dots */}
    <circle cx="22" cy="54" r="3" fill="#B8E0F7" />
    <circle cx="58" cy="54" r="3" fill="#B8E0F7" />
    <circle cx="22" cy="74" r="3" fill="#B8E0F7" />
    <circle cx="58" cy="74" r="3" fill="#B8E0F7" />
    {/* Bottom stripe */}
    <rect x="14" y="84" width="52" height="8" rx="2" fill="#7EC8E3" opacity="0.5" />
    {/* Top cap */}
    <rect x="30" y="4" width="20" height="8" rx="2" fill="#7EC8E3" />
  </svg>
);

const milkPositions = [
  { top: "4%", left: "2%", size: 80, opacity: 0.7, rotate: -10, delay: 0 },
  { top: "4%", left: "22%", size: 90, opacity: 0.8, rotate: 5, delay: 0.3 },
  { top: "4%", left: "42%", size: 75, opacity: 0.6, rotate: -5, delay: 0.6 },
  { top: "4%", right: "18%", size: 85, opacity: 0.75, rotate: 12, delay: 0.2 },
  { top: "4%", right: "2%", size: 70, opacity: 0.5, rotate: -8, delay: 0.5 },
  { top: "38%", left: "2%", size: 85, opacity: 0.65, rotate: 6, delay: 0.4 },
  { top: "38%", left: "22%", size: 78, opacity: 0.7, rotate: -14, delay: 0.1 },
  { top: "38%", left: "42%", size: 88, opacity: 0.6, rotate: 9, delay: 0.7 },
  { top: "38%", right: "18%", size: 72, opacity: 0.55, rotate: -3, delay: 0.35 },
  { top: "38%", right: "2%", size: 80, opacity: 0.68, rotate: 7, delay: 0.6 },
  { top: "72%", left: "2%", size: 76, opacity: 0.6, rotate: -11, delay: 0.25 },
  { top: "72%", left: "22%", size: 84, opacity: 0.72, rotate: 4, delay: 0.5 },
  { top: "72%", left: "42%", size: 79, opacity: 0.58, rotate: -7, delay: 0.15 },
  { top: "72%", right: "18%", size: 88, opacity: 0.65, rotate: 13, delay: 0.45 },
  { top: "72%", right: "2%", size: 73, opacity: 0.5, rotate: -6, delay: 0.7 },
];

export default function LoginPage() {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [showPassword, setShowPassword] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [mounted, setMounted] = useState(false);

  useEffect(() => {
    setTimeout(() => setMounted(true), 50);
  }, []);

  const handleLogin = (e) => {
    e.preventDefault();
    setError("");
    if (!username || !password) {
      setError("Username dan password wajib diisi.");
      return;
    }
    setLoading(true);
    setTimeout(() => {
      setLoading(false);
      if (username === "admin" && password === "admin123") {
        alert("Login berhasil! Selamat datang, Admin.");
      } else {
        setError("Username atau password salah.");
      }
    }, 1500);
  };

  return (
    <div className="relative min-h-screen overflow-hidden bg-[#daeef9] font-sans">
      {/* Floating milk cartons background */}
      <div className="absolute inset-0 pointer-events-none">
        {milkPositions.map((pos, i) => (
          <div
            key={i}
            className="absolute transition-all"
            style={{
              top: pos.top,
              left: pos.left,
              right: pos.right,
              transitionDuration: "0.8s",
              transitionDelay: `${pos.delay}s`,
              transform: mounted ? `translateY(0) scale(1)` : `translateY(-30px) scale(0.85)`,
              opacity: mounted ? pos.opacity : 0,
            }}
          >
            <MilkCarton size={pos.size} opacity={1} rotate={pos.rotate} />
          </div>
        ))}
      </div>

      {/* Susu Gepuk branding text */}
      <div
        className="absolute left-8 top-1/2 -translate-y-1/2 select-none"
        style={{
          transition: "opacity 1s ease 0.4s, transform 1s ease 0.4s",
          opacity: mounted ? 1 : 0,
          transform: mounted ? "translateX(0) translateY(-50%)" : "translateX(-40px) translateY(-50%)",
        }}
      >
        <span
          className="text-5xl font-extrabold tracking-tight"
          style={{
            fontFamily: "'Georgia', serif",
            color: "#1a6fa8",
            textShadow: "2px 2px 0 #fff, 4px 4px 0 rgba(0,120,200,0.12)",
            letterSpacing: "-1px",
          }}
        >
          Susu Gepuk
        </span>
      </div>

      {/* Top bar */}
      <div className="absolute top-0 left-0 right-0 h-8 bg-white/30 backdrop-blur-sm flex items-center px-4 z-10">
        <span className="text-xs text-blue-700 font-semibold tracking-widest uppercase opacity-70">login adm</span>
      </div>

      {/* Login Card */}
      <div className="absolute right-[8%] top-1/2 -translate-y-1/2 z-20">
        <div
          className="bg-white rounded-2xl shadow-2xl px-10 py-10 w-[370px]"
          style={{
            transition: "opacity 0.8s ease 0.2s, transform 0.8s ease 0.2s",
            opacity: mounted ? 1 : 0,
            transform: mounted ? "translateY(0)" : "translateY(30px)",
            boxShadow: "0 8px 40px rgba(0,100,200,0.13), 0 2px 8px rgba(0,0,0,0.07)",
          }}
        >
          {/* Logo + Brand */}
          <div className="mb-2 flex items-center gap-2">
            <div className="w-9 h-9 rounded-lg bg-blue-100 flex items-center justify-center">
              <MilkCarton size={28} opacity={1} rotate={0} />
            </div>
            <span
              className="text-sm font-bold tracking-widest uppercase"
              style={{ color: "#29aae1", letterSpacing: "0.18em", fontFamily: "Georgia, serif" }}
            >
              SUGEP
            </span>
          </div>

          <h1 className="text-3xl font-bold text-gray-800 mb-1" style={{ fontFamily: "Georgia, serif" }}>
            Sign in
          </h1>
          <p className="text-xs text-gray-400 mb-6">Masuk ke panel admin Susu Gepuk</p>

          <form onSubmit={handleLogin} autoComplete="off">
            {/* Username */}
            <div className="mb-4">
              <label className="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wider">
                Enter your username
              </label>
              <input
                type="text"
                placeholder="Username or email address"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                className="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition"
                style={{ background: "#f8fbff" }}
              />
            </div>

            {/* Password */}
            <div className="mb-2">
              <label className="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wider">
                Enter your Password
              </label>
              <div className="relative">
                <input
                  type={showPassword ? "text" : "password"}
                  placeholder="Password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  className="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-transparent transition pr-10"
                  style={{ background: "#f8fbff" }}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword((v) => !v)}
                  className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-blue-400 transition text-xs"
                  tabIndex={-1}
                >
                  {showPassword ? "🙈" : "👁"}
                </button>
              </div>
            </div>

            {/* Forgot Password */}
            <div className="flex justify-end mb-4">
              <button
                type="button"
                className="text-xs font-medium text-blue-400 hover:text-blue-600 transition"
              >
                Forgot Password
              </button>
            </div>

            {/* Error */}
            {error && (
              <div className="mb-3 px-3 py-2 bg-red-50 border border-red-200 rounded-lg text-xs text-red-500 font-medium">
                {error}
              </div>
            )}

            {/* Submit */}
            <button
              type="submit"
              disabled={loading}
              className="w-full py-3 rounded-xl text-white font-bold text-sm tracking-wider transition-all duration-200 shadow-md hover:shadow-lg active:scale-95"
              style={{
                background: loading
                  ? "#a0d4ef"
                  : "linear-gradient(90deg, #29aae1 0%, #1a6fa8 100%)",
                cursor: loading ? "not-allowed" : "pointer",
              }}
            >
              {loading ? (
                <span className="flex items-center justify-center gap-2">
                  <svg className="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                  </svg>
                  Memproses...
                </span>
              ) : (
                "Sign In"
              )}
            </button>
          </form>

          <p className="text-center text-xs text-gray-300 mt-6">
            © {new Date().getFullYear()} Susu Gepuk — Admin Panel
          </p>
        </div>
      </div>

      {/* Inline CSS animations */}
      <style>{`
        @keyframes float {
          0%, 100% { transform: translateY(0px); }
          50% { transform: translateY(-10px); }
        }
      `}</style>
    </div>
  );
}

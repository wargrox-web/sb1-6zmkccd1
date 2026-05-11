import { Sword, Zap, MessageCircle, ExternalLink } from 'lucide-react';

export default function Footer() {
  return (
    <footer className="relative overflow-hidden bg-[#020814] border-t border-white/10">
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom,rgba(234,179,8,0.04)_0%,transparent_70%)]" />

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
          <div className="md:col-span-1">
            <div className="flex items-center gap-2 mb-4">
              <div className="relative">
                <Sword className="w-7 h-7 text-yellow-400" />
                <Zap className="w-3 h-3 text-orange-400 absolute -top-1 -right-1" />
              </div>
              <div className="flex flex-col leading-none">
                <span className="text-yellow-400 font-black text-lg tracking-widest uppercase">MU Online</span>
                <span className="text-white/60 text-[10px] tracking-[0.3em] uppercase">Season 6 · WebEngine 1.2.6</span>
              </div>
            </div>
            <p className="text-gray-500 text-sm leading-relaxed">
              El servidor de MU Online más completo de Latinoamérica. Servidor Season 6 con experiencia premium.
            </p>
          </div>

          <div>
            <h4 className="text-white font-bold text-sm mb-4 uppercase tracking-wider">Navegación</h4>
            <ul className="space-y-2">
              {['Rankings', 'Clanes', 'Asesinos', 'Pack de Inicio', 'Streams', 'Chat IA'].map((item) => (
                <li key={item}>
                  <a href={`#${item.toLowerCase().replace(' ', '-')}`} className="text-gray-500 hover:text-yellow-400 text-sm transition-colors">
                    {item}
                  </a>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="text-white font-bold text-sm mb-4 uppercase tracking-wider">Servidor</h4>
            <ul className="space-y-2 text-sm">
              {[
                ['EXP Rate', '9999x'],
                ['Drop Rate', '80%'],
                ['Reset Level', '400'],
                ['Max Resets', 'Sin Límite'],
                ['Master Reset', 'Si'],
                ['WebEngine', '1.2.6'],
              ].map(([label, val]) => (
                <li key={label} className="flex justify-between">
                  <span className="text-gray-600">{label}</span>
                  <span className="text-gray-300 font-semibold">{val}</span>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="text-white font-bold text-sm mb-4 uppercase tracking-wider">Comunidad</h4>
            <div className="space-y-3">
              {[
                { label: 'Discord', sub: 'Soporte 24/7', icon: MessageCircle, color: 'text-blue-400' },
                { label: 'TikTok', sub: '@muonlineserver', icon: ExternalLink, color: 'text-pink-400' },
                { label: 'Facebook', sub: 'Grupo oficial', icon: ExternalLink, color: 'text-blue-500' },
              ].map((s) => {
                const Icon = s.icon;
                return (
                  <a key={s.label} href="#" className="flex items-center gap-3 group">
                    <div className="w-8 h-8 rounded-lg bg-white/5 group-hover:bg-white/10 flex items-center justify-center transition-colors">
                      <Icon className={`w-4 h-4 ${s.color}`} />
                    </div>
                    <div>
                      <p className="text-gray-300 text-xs font-semibold group-hover:text-white transition-colors">{s.label}</p>
                      <p className="text-gray-600 text-xs">{s.sub}</p>
                    </div>
                  </a>
                );
              })}
            </div>
          </div>
        </div>

        <div className="border-t border-white/8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
          <p className="text-gray-600 text-xs">
            &copy; {new Date().getFullYear()} MU Online Season 6. Todos los derechos reservados.
          </p>
          <p className="text-gray-700 text-xs">
            MU Online es marca registrada de Webzen. Este es un servidor privado.
          </p>
        </div>
      </div>
    </footer>
  );
}

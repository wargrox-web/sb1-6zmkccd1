import Header from './components/Header';
import HeroSlider from './components/HeroSlider';
import StarterPack from './components/StarterPack';
import Rankings from './components/Rankings';
import LiveStream from './components/LiveStream';
import AIChat from './components/AIChat';
import Footer from './components/Footer';

export default function App() {
  return (
    <div className="min-h-screen bg-[#020814] text-white overflow-x-hidden">
      <Header />
      <HeroSlider />
      <Rankings />
      <StarterPack />
      <LiveStream />
      <Footer />
      <AIChat />
    </div>
  );
}

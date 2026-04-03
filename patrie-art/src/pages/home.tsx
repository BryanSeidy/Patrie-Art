import { useEffect, useRef, useState } from "react";
import Image from "next/image";
import { motion, useInView, useScroll, useTransform, type Variants } from "framer-motion";
import {
  ArrowRight,
  ChevronDown,
  AtSign,
  Globe2,
  HandCoins,
  Mail,
  MapPin,
  Menu,
  Phone,
  Play,
  Quote,
  Sparkles,
  X,
} from "lucide-react";

import { Button } from "@/components/ui/button";
import { useToast } from "@/hooks/use-toast";

const sectionReveal: Variants = {
  hidden: { opacity: 0, y: 40 },
  show: {
    opacity: 1,
    y: 0,
    transition: { duration: 0.8, ease: "easeOut" as const },
  },
};

function ImmersiveSection({
  children,
  className = "",
  id,
}: {
  children: React.ReactNode;
  className?: string;
  id?: string;
}) {
  const ref = useRef<HTMLElement | null>(null);
  const inView = useInView(ref, { once: true, margin: "-12%" });

  return (
    <motion.section
      ref={ref}
      id={id}
      initial="hidden"
      animate={inView ? "show" : "hidden"}
      variants={sectionReveal}
      className={className}
    >
      {children}
    </motion.section>
  );
}

function Counter({ value, suffix = "" }: { value: number; suffix?: string }) {
  const [count, setCount] = useState(0);
  const ref = useRef<HTMLSpanElement | null>(null);
  const isVisible = useInView(ref, { once: true });

  useEffect(() => {
    if (!isVisible) return;
    let current = 0;
    const step = Math.max(1, Math.floor(value / 70));
    const timer = setInterval(() => {
      current += step;
      if (current >= value) {
        setCount(value);
        clearInterval(timer);
      } else {
        setCount(current);
      }
    }, 24);

    return () => clearInterval(timer);
  }, [isVisible, value]);

  return (
    <span ref={ref}>
      {count}
      {suffix}
    </span>
  );
}

export default function Home() {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [activeStory, setActiveStory] = useState(0);
  const [lightboxImage, setLightboxImage] = useState<string | null>(null);
  const { toast } = useToast();

  const { scrollY } = useScroll();
  const heroBgY = useTransform(scrollY, [0, 1000], [0, 220]);
  const heroTextY = useTransform(scrollY, [0, 700], [0, 140]);
  const heroOpacity = useTransform(scrollY, [0, 600], [1, 0]);

  useEffect(() => {
    const onScroll = () => setIsScrolled(window.scrollY > 40);
    window.addEventListener("scroll", onScroll);
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  const scrollTo = (id: string) => {
    setIsMobileMenuOpen(false);
    const node = document.getElementById(id);
    if (!node) return;
    window.scrollTo({ top: node.offsetTop - 80, behavior: "smooth" });
  };

  const nav = [
    { label: "Manifeste", id: "manifeste" },
    { label: "Histoire", id: "histoire" },
    { label: "Projets", id: "projets" },
    { label: "Impact", id: "impact" },
    { label: "Galerie", id: "galerie" },
    { label: "Contact", id: "contact" },
  ];

  return (
    <div className="min-h-screen bg-background text-foreground selection:bg-[var(--metal)] selection:text-black">
      <nav
        className={`fixed top-0 z-50 w-full transition-all duration-500 ${
          isScrolled
            ? "border-b border-white/10 bg-black/75 py-4 backdrop-blur-2xl"
            : "bg-transparent py-6"
        }`}
      >
        <div className="container mx-auto flex items-center justify-between px-6">
          <button
            onClick={() => window.scrollTo({ top: 0, behavior: "smooth" })}
            className="group flex items-center gap-3"
            data-testid="link-home"
          >
            <Image src="/favicon.svg" alt="Patrie Art" width={42} height={42} />
            <span className="font-display text-lg tracking-[0.14em] text-white">PATRIE ART</span>
          </button>

          <div className="hidden items-center gap-7 lg:flex">
            {nav.map((item) => (
              <button
                key={item.id}
                onClick={() => scrollTo(item.id)}
                className="text-xs uppercase tracking-[0.2em] text-white/75 transition hover:text-[var(--metal)]"
              >
                {item.label}
              </button>
            ))}
            <Button
              onClick={() => scrollTo("cta")}
              className="rounded-none border border-[var(--metal)] bg-[var(--metal)] px-6 text-xs font-bold uppercase tracking-[0.2em] text-black hover:bg-[#f1d9ac]"
            >
              Participer
            </Button>
          </div>

          <button className="text-white lg:hidden" onClick={() => setIsMobileMenuOpen((v) => !v)}>
            {isMobileMenuOpen ? <X size={28} /> : <Menu size={28} />}
          </button>
        </div>

        {isMobileMenuOpen && (
          <div className="mt-5 flex flex-col gap-4 border-t border-white/10 bg-black/90 px-6 py-6 lg:hidden">
            {nav.map((item) => (
              <button
                key={item.id}
                onClick={() => scrollTo(item.id)}
                className="text-left text-white/80"
              >
                {item.label}
              </button>
            ))}
          </div>
        )}
      </nav>

      <section className="hero-frame relative flex min-h-[100dvh] items-center overflow-hidden">
        <motion.div className="absolute inset-0" style={{ y: heroBgY }}>
          <Image src="/images/hero.png" alt="Danse patrimoniale" fill priority sizes="100vw" className="h-[120%] w-full object-cover" />
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(188,123,56,0.25),transparent_45%),linear-gradient(180deg,rgba(8,6,4,0.28),rgba(8,6,4,0.84))]" />
          <div className="african-pattern absolute inset-0" />
        </motion.div>

        <motion.div className="container relative z-10 mx-auto px-6 pt-24" style={{ y: heroTextY, opacity: heroOpacity }}>
          <div className="max-w-4xl space-y-8">
            <div className="inline-flex items-center gap-3 border border-[var(--metal)]/40 bg-black/35 px-4 py-2 text-[11px] uppercase tracking-[0.22em] text-[var(--metal)]">
              <Sparkles size={14} />
              Depuis 2011 · Douala · Patrimoine vivant
            </div>
            <h1 className="font-display text-4xl leading-[1.05] text-white md:text-7xl lg:text-8xl">
              Construire
              <br />
              <span className="text-[var(--metal)]">l’identité culturelle</span>
              <br />
              camerounaise
            </h1>
            <p className="max-w-2xl text-lg text-white/80 md:text-2xl">
              Patrie Art crée un pont Afrique–Europe à travers la danse, la transmission intergénérationnelle et la médiation culturelle.
            </p>
            <div className="flex flex-col gap-4 sm:flex-row">
              <Button
                onClick={() => scrollTo("projets")}
                className="h-14 rounded-none bg-[var(--metal)] px-8 text-xs font-black uppercase tracking-[0.22em] text-black hover:bg-white"
              >
                Découvrir les projets <ArrowRight className="ml-2" size={16} />
              </Button>
              <Button
                variant="outline"
                onClick={() => scrollTo("contact")}
                className="h-14 rounded-none border-[var(--metal)] bg-black/40 px-8 text-xs uppercase tracking-[0.22em] text-white hover:bg-[var(--metal)] hover:text-black"
              >
                Rejoindre le mouvement
              </Button>
            </div>
          </div>
        </motion.div>

        <button
          onClick={() => scrollTo("manifeste")}
          className="absolute bottom-8 left-1/2 z-20 -translate-x-1/2 text-[var(--metal)]"
        >
          <ChevronDown size={34} />
        </button>
      </section>

      <ImmersiveSection id="manifeste" className="border-y border-white/10 bg-[var(--surface)] py-24">
        <div className="container mx-auto grid gap-10 px-6 lg:grid-cols-[1fr_1.4fr] lg:items-end">
          <div>
            <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Manifeste</p>
            <h2 className="mt-4 font-display text-4xl text-white">Une mémoire à transmettre, une culture à vivre.</h2>
          </div>
          <p className="font-serif-display text-2xl italic leading-relaxed text-white/85 md:text-3xl">
            « La culture n’est pas un souvenir figé : c’est un mouvement collectif qui relie héritage, jeunesse et avenir. »
          </p>
        </div>
      </ImmersiveSection>

      <ImmersiveSection id="histoire" className="bg-[var(--earth)] py-28">
        <div className="container mx-auto px-6">
          <div className="mb-16 grid gap-12 lg:grid-cols-2 lg:items-center">
            <div className="space-y-6">
              <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Histoire & mission</p>
              <h2 className="font-display text-4xl text-white md:text-5xl">Depuis 2011, Patrie Art active les récits du Cameroun.</h2>
              <p className="text-lg leading-relaxed text-white/78">
                L’association valorise le patrimoine culturel camerounais, sensibilise les jeunes à leurs traditions, et développe des coopérations artistiques internationales pour faire dialoguer les territoires.
              </p>
            </div>
            <div className="relative border border-[var(--metal)]/30 p-2">
              <Image src="/images/about.png" alt="Histoire Patrie Art" width={1200} height={900} className="aspect-[4/3] w-full object-cover" />
            </div>
          </div>

          <div className="grid gap-6 md:grid-cols-3">
            {[
              { value: 2011, label: "année de création" },
              { value: 2000, suffix: "+", label: "participants à l’Acte 9" },
              { value: 3, label: "axes mission : patrimoine, jeunesse, coopération" },
            ].map((item, idx) => (
              <div key={idx} className="immersive-card p-8">
                <div className="font-display text-5xl text-[var(--metal)]">
                  <Counter value={item.value} suffix={item.suffix} />
                </div>
                <p className="mt-3 text-xs uppercase tracking-[0.18em] text-white/70">{item.label}</p>
              </div>
            ))}
          </div>
        </div>
      </ImmersiveSection>

      <ImmersiveSection id="projets" className="bg-background py-28">
        <div className="container mx-auto space-y-16 px-6">
          <div className="text-center">
            <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Projets phares</p>
            <h2 className="mt-4 font-display text-4xl text-white md:text-6xl">Scènes culturelles à fort impact</h2>
          </div>

          <article className="project-cinematic grid gap-8 overflow-hidden border border-[var(--metal)]/30 lg:grid-cols-2">
            <div className="relative min-h-[380px]">
              <Image src="/images/festival.png" alt="La Nuit du Patrimoine" fill className="object-cover" />
              <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent" />
              <div className="absolute bottom-5 left-5 border border-[var(--metal)]/40 bg-black/45 px-4 py-2 text-xs uppercase tracking-[0.2em] text-[var(--metal)]">
                La Nuit du Patrimoine
              </div>
            </div>
            <div className="space-y-6 p-8 lg:p-12">
              <h3 className="font-display text-3xl text-white">Expérience scène / conférence / exposition</h3>
              <p className="text-white/75">
                Une dramaturgie culturelle sur 6 jours : spectacles de danse, conférences, débats et expositions pour relier savoirs ancestraux et création contemporaine.
              </p>
              <div className="grid gap-3 text-sm text-white/75 sm:grid-cols-3">
                <div className="border border-white/15 p-4">Acte 9 · 2025</div>
                <div className="border border-white/15 p-4">7 sites culturels</div>
                <div className="border border-white/15 p-4">+2 000 publics</div>
              </div>
              <div className="timeline-rail">
                <span>Ouverture rituelle</span>
                <span>Conférences & débats</span>
                <span>Final chorégraphique</span>
              </div>
            </div>
          </article>

          <article className="immersive-card grid gap-8 p-8 lg:grid-cols-[1.2fr_1fr] lg:p-12">
            <div className="space-y-6">
              <div className="inline-flex items-center gap-2 text-[var(--metal)]">
                <Globe2 size={18} />
                <p className="text-xs uppercase tracking-[0.2em]">Bâtir le Commun</p>
              </div>
              <h3 className="font-display text-3xl text-white">Une narration internationale Cameroun · France · Allemagne</h3>
              <p className="text-white/75">
                Programme de coopération culturelle et artistique qui connecte création, pédagogie, médiation et mobilité des artistes entre l’Afrique et l’Europe.
              </p>
              <div className="grid gap-4 md:grid-cols-2">
                <div className="border border-white/15 p-4 text-sm text-white/75">Résidences artistiques croisées</div>
                <div className="border border-white/15 p-4 text-sm text-white/75">Modules éducatifs & transmission</div>
                <div className="border border-white/15 p-4 text-sm text-white/75">Rencontres publiques multiculturelles</div>
                <div className="border border-white/15 p-4 text-sm text-white/75">Co-création chorégraphique</div>
              </div>
            </div>
            <div className="map-route rounded-sm border border-[var(--metal)]/30 p-6">
              <h4 className="text-sm uppercase tracking-[0.16em] text-white/70">Trajectoire culturelle</h4>
              <div className="mt-8 space-y-5 text-white">
                <div className="flex items-center justify-between"><span>Douala</span><span>🇨🇲</span></div>
                <div className="route-line" />
                <div className="flex items-center justify-between"><span>Paris</span><span>🇫🇷</span></div>
                <div className="route-line" />
                <div className="flex items-center justify-between"><span>Berlin</span><span>🇩🇪</span></div>
              </div>
            </div>
          </article>
        </div>
      </ImmersiveSection>

      <ImmersiveSection id="impact" className="bg-[var(--surface)] py-28">
        <div className="container mx-auto px-6">
          <div className="mb-14 text-center">
            <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Impact & communauté</p>
            <h2 className="mt-4 font-display text-4xl text-white">Des résultats qui transforment les territoires</h2>
          </div>

          <div className="grid gap-6 lg:grid-cols-4">
            {[
              [1300, "jeunes sensibilisés"],
              [31, "compagnies de danse"],
              [26, "établissements partenaires"],
              [13, "orphelinats accompagnés"],
            ].map(([n, label], idx) => (
              <div key={idx} className="immersive-card p-7 text-center">
                <p className="font-display text-5xl text-[var(--metal)]">
                  <Counter value={Number(n)} />
                </p>
                <p className="mt-3 text-xs uppercase tracking-[0.18em] text-white/70">{String(label)}</p>
              </div>
            ))}
          </div>

          <div className="mt-12 grid gap-6 lg:grid-cols-3">
            {[
              {
                quote:
                  "Nos élèves redécouvrent leurs racines à travers la danse. Les familles voient une vraie fierté revenir.",
                author: "Partenaire scolaire · Douala",
              },
              {
                quote:
                  "Patrie Art nous a permis de présenter nos traditions dans un cadre contemporain et international.",
                author: "Artiste associée · La Nuit du Patrimoine",
              },
              {
                quote:
                  "Le projet Bâtir le Commun crée un dialogue réel entre communautés culturelles africaines et européennes.",
                author: "Médiateur culturel · Coopération Europe",
              },
            ].map((item, idx) => (
              <button
                key={idx}
                onClick={() => setActiveStory(idx)}
                className={`immersive-card text-left transition ${activeStory === idx ? "ring-1 ring-[var(--metal)]" : "opacity-80"} p-6`}
              >
                <Quote className="text-[var(--metal)]" size={20} />
                <p className="mt-4 leading-relaxed text-white/80">{item.quote}</p>
                <p className="mt-4 text-xs uppercase tracking-[0.16em] text-white/55">{item.author}</p>
              </button>
            ))}
          </div>
        </div>
      </ImmersiveSection>

      <ImmersiveSection id="galerie" className="bg-background py-28">
        <div className="container mx-auto px-6">
          <div className="mb-14 flex items-end justify-between gap-6">
            <div>
              <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Galerie immersive</p>
              <h2 className="mt-4 font-display text-4xl text-white">Fragments visuels du patrimoine vivant</h2>
            </div>
            <p className="hidden max-w-sm text-sm text-white/65 md:block">
              Cliquez pour agrandir chaque image et explorer l’univers scénique de Patrie Art.
            </p>
          </div>

          <div className="columns-1 gap-5 space-y-5 md:columns-2 lg:columns-3">
            {["/images/hero.png", "/images/festival.png", "/images/about.png", "/images/team_1.png", "/images/team_2.png", "/images/team_3.png"].map((src) => (
              <button
                key={src}
                onClick={() => setLightboxImage(src)}
                className="group relative block w-full overflow-hidden border border-white/10"
              >
                <Image
                  src={src}
                  alt="Galerie Patrie Art"
                  width={1200}
                  height={900}
                  className="h-auto w-full transition duration-700 group-hover:scale-105 group-hover:brightness-110"
                />
                <span className="absolute bottom-3 right-3 flex items-center gap-2 bg-black/60 px-3 py-1 text-xs uppercase tracking-[0.16em] text-[var(--metal)]">
                  <Play size={12} /> voir
                </span>
              </button>
            ))}
          </div>
        </div>
      </ImmersiveSection>

      <ImmersiveSection id="cta" className="border-y border-white/10 bg-[var(--earth)] py-24">
        <div className="container mx-auto grid gap-8 px-6 lg:grid-cols-2 lg:items-center">
          <div className="space-y-5">
            <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Agir maintenant</p>
            <h2 className="font-display text-4xl text-white">Soutenez la transmission culturelle camerounaise</h2>
            <p className="text-white/75">
              Contribuez à la création artistique, à la médiation culturelle et à la formation de la jeunesse.
            </p>
          </div>
          <div className="grid gap-4 sm:grid-cols-2">
            <Button className="h-14 rounded-none bg-[var(--metal)] text-xs font-black uppercase tracking-[0.2em] text-black hover:bg-white">
              <HandCoins className="mr-2" size={16} /> Faire un don
            </Button>
            <Button
              variant="outline"
              className="h-14 rounded-none border-[var(--metal)] bg-black/35 text-xs uppercase tracking-[0.2em] text-white hover:bg-[var(--metal)] hover:text-black"
            >
              Newsletter
            </Button>
          </div>
        </div>
      </ImmersiveSection>

      <ImmersiveSection id="contact" className="bg-background py-28">
        <div className="container mx-auto grid gap-12 px-6 lg:grid-cols-2">
          <div className="space-y-8">
            <div>
              <p className="text-xs uppercase tracking-[0.2em] text-[var(--metal)]">Contact</p>
              <h2 className="mt-4 font-display text-4xl text-white">Co-construisons la prochaine scène culturelle.</h2>
            </div>
            <div className="space-y-5">
              <div className="contact-row"><Phone size={18} /><span>+237 656 855 822 · +237 671 868 108</span></div>
              <div className="contact-row"><Mail size={18} /><span>artpatrie@gmail.com</span></div>
              <div className="contact-row"><MapPin size={18} /><span>Douala, Cameroun</span></div>
              <div className="contact-row"><AtSign size={18} /><span>Patrie Art</span></div>
            </div>
          </div>

          <form
            className="immersive-card space-y-5 p-8"
            onSubmit={(e) => {
              e.preventDefault();
              toast({
                title: "Message envoyé",
                description: "Merci. Nous reviendrons vers vous rapidement.",
              });
              (e.target as HTMLFormElement).reset();
            }}
          >
            <div>
              <label className="label">Nom complet</label>
              <input required className="input" />
            </div>
            <div>
              <label className="label">Email</label>
              <input required type="email" className="input" />
            </div>
            <div>
              <label className="label">Objet</label>
              <input required className="input" />
            </div>
            <div>
              <label className="label">Message</label>
              <textarea required rows={5} className="input resize-none" />
            </div>
            <Button className="h-14 w-full rounded-none bg-[var(--metal)] font-black uppercase tracking-[0.2em] text-black hover:bg-white">
              Envoyer
            </Button>
          </form>
        </div>
      </ImmersiveSection>

      <footer className="border-t border-white/10 bg-black py-12">
        <div className="container mx-auto flex flex-col items-center justify-between gap-6 px-6 md:flex-row">
          <div className="flex items-center gap-3">
            <Image src="/favicon.svg" alt="logo" width={40} height={40} />
            <span className="font-display tracking-[0.14em] text-white">PATRIE ART</span>
          </div>
          <p className="text-center text-xs uppercase tracking-[0.18em] text-white/55">
            © 2026 Patrie Art · Association engagée depuis 2011 pour le patrimoine culturel camerounais
          </p>
        </div>
      </footer>

      {lightboxImage && (
        <button
          onClick={() => setLightboxImage(null)}
          className="fixed inset-0 z-[60] flex items-center justify-center bg-black/90 p-6"
        >
          <Image
            src={lightboxImage}
            alt="Agrandissement galerie"
            width={1800}
            height={1200}
            unoptimized
            className="max-h-[90vh] max-w-[90vw] object-contain"
          />
        </button>
      )}
    </div>
  );
}

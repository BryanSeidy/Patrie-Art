import { useState, useEffect, useRef } from "react";
import Image from "next/image";
import { motion, useInView, useScroll, useTransform } from "framer-motion";
import { 
  Menu, X, Phone, Mail, MapPin, Facebook, 
  Music, ShieldCheck, Star, Users, BookOpen, Globe, Award, ChevronDown
} from "lucide-react";
import { Button } from "@/components/ui/button";
import logoPath from "@assets/patrieart_logo_1775123877725.png";
import { useToast } from "@/hooks/use-toast";

const staggerContainer = {
  hidden: { opacity: 0 },
  show: {
    opacity: 1,
    transition: { staggerChildren: 0.15 }
  }
};

const itemVariant = {
  hidden: { opacity: 0, y: 40 },
  show: { opacity: 1, y: 0, transition: { type: "spring", stiffness: 50, damping: 15 } }
};

const fadeSlideUp = {
  hidden: { opacity: 0, y: 30 },
  show: { opacity: 1, y: 0, transition: { duration: 0.6, ease: "easeOut" } }
};

function AnimatedSection({ children, className = "", id = "" }: { children: React.ReactNode, className?: string, id?: string }) {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: "-10%" });

  return (
    <motion.section
      id={id}
      ref={ref}
      variants={staggerContainer}
      initial="hidden"
      animate={isInView ? "show" : "hidden"}
      className={className}
    >
      {children}
    </motion.section>
  );
}

function AnimatedNumber({ value }: { value: number }) {
  const [count, setCount] = useState(0);
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true });

  useEffect(() => {
    if (isInView) {
      let start = 0;
      const end = value;
      const duration = 2000;
      const incrementTime = Math.max(10, Math.floor(duration / end));
      
      const timer = setInterval(() => {
        start += Math.ceil(end / (duration / incrementTime));
        if (start > end) {
          setCount(end);
          clearInterval(timer);
        } else {
          setCount(start);
        }
      }, incrementTime);
      return () => clearInterval(timer);
    }
  }, [value, isInView]);

  return <span ref={ref}>{count}</span>;
}

const Divider = () => (
  <div className="flex items-center justify-center my-16 opacity-50">
    <div className="h-[1px] w-24 bg-[var(--gold)]"></div>
    <div className="mx-4 text-[var(--gold)] rotate-45 w-2 h-2 bg-[var(--gold)]"></div>
    <div className="h-[1px] w-24 bg-[var(--gold)]"></div>
  </div>
);

export default function Home() {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const { toast } = useToast();
  
  const { scrollY } = useScroll();
  const heroOpacity = useTransform(scrollY, [0, 600], [1, 0]);
  const heroY = useTransform(scrollY, [0, 600], [0, 150]);
  const bgY = useTransform(scrollY, [0, 1000], [0, 300]);

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 50);
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  const scrollTo = (id: string) => {
    setIsMobileMenuOpen(false);
    const el = document.getElementById(id);
    if (el) {
      const top = el.offsetTop - 80;
      window.scrollTo({ top, behavior: "smooth" });
    }
  };

  const navLinks = [
    { name: "À propos", id: "a-propos" },
    { name: "Missions", id: "missions" },
    { name: "Services", id: "services" },
    { name: "Projets", id: "projets" },
    { name: "Équipe", id: "equipe" },
    { name: "Contact", id: "contact" }
  ];

  return (
    <div className="min-h-screen bg-background font-sans text-foreground selection:bg-[var(--gold)] selection:text-black">
      {/* 1. NAVIGATION */}
      <nav className={`fixed top-0 w-full z-50 transition-all duration-500 ${isScrolled ? "bg-background/90 backdrop-blur-md border-b border-white/5 py-4 shadow-2xl" : "bg-transparent py-6"}`}>
        <div className="container mx-auto px-6 flex justify-between items-center">
          <div className="flex items-center gap-3 cursor-pointer" onClick={() => window.scrollTo(0, 0)} data-testid="link-home">
            <Image src={logoPath} alt="Patrie Art Logo" width={40} height={40} className="object-contain" />
            <span className="font-display font-bold text-xl tracking-wider text-white">
              PATRIE ART
            </span>
          </div>

          <div className="hidden lg:flex items-center gap-8">
            {navLinks.map(link => (
              <button 
                key={link.id} 
                onClick={() => scrollTo(link.id)}
                data-testid={`link-nav-${link.id}`}
                className="text-sm font-medium tracking-wide uppercase transition-colors hover:text-[var(--gold)] text-white/80"
              >
                {link.name}
              </button>
            ))}
          </div>

          <button 
            data-testid="button-mobile-menu"
            className="lg:hidden p-2 text-white hover:text-[var(--gold)] transition-colors"
            onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
          >
            {isMobileMenuOpen ? <X size={28} /> : <Menu size={28} />}
          </button>
        </div>

        {/* Mobile Menu */}
        {isMobileMenuOpen && (
          <motion.div 
            initial={{ opacity: 0, y: -20 }}
            animate={{ opacity: 1, y: 0 }}
            className="lg:hidden absolute top-full left-0 w-full bg-background/95 backdrop-blur-xl border-b border-white/10 p-6 flex flex-col gap-6"
          >
            {navLinks.map(link => (
              <button 
                key={link.id} 
                onClick={() => scrollTo(link.id)}
                data-testid={`link-mobile-nav-${link.id}`}
                className="text-left text-lg font-display uppercase tracking-wider text-white/90 hover:text-[var(--gold)] transition-colors"
              >
                {link.name}
              </button>
            ))}
          </motion.div>
        )}
      </nav>

      {/* 2. HERO */}
      <section className="relative h-[100dvh] flex items-center justify-center overflow-hidden">
        <motion.div className="absolute inset-0 z-0 w-full h-[120%]" style={{ y: bgY }}>
          <img 
            src="/images/hero.png" 
            alt="Traditional Cameroonian Dancers" 
            className="w-full h-full object-cover"
          />
          <div className="absolute inset-0 bg-gradient-to-b from-[rgba(10,8,5,0.7)] to-[rgba(10,8,5,0.4)]" />
        </motion.div>
        
        <motion.div 
          className="container mx-auto px-6 relative z-10 pt-20"
          style={{ opacity: heroOpacity, y: heroY }}
        >
          <motion.div 
            variants={staggerContainer}
            initial="hidden"
            animate="show"
            className="max-w-4xl"
          >
            <motion.div variants={itemVariant} className="inline-flex items-center gap-2 px-4 py-2 border border-[var(--gold)]/30 rounded-full bg-[var(--gold)]/10 backdrop-blur-sm mb-8">
              <span className="text-[var(--gold)] text-xs font-bold tracking-[0.2em] uppercase">
                FONDÉE EN 2013 · DOUALA, CAMEROUN
              </span>
            </motion.div>
            
            <h1 className="font-display text-5xl md:text-7xl lg:text-8xl font-black text-white leading-[1.1] mb-8 uppercase">
              <motion.span variants={itemVariant} className="block">ENSEMBLE,</motion.span>
              <motion.span variants={itemVariant} className="block">CONSTRUISONS</motion.span>
              <motion.span variants={itemVariant} className="block">UNE IDENTITÉ</motion.span>
              <motion.span variants={itemVariant} className="block text-[var(--gold)]">CAMEROUNAISE</motion.span>
            </h1>
            
            <motion.p variants={itemVariant} className="text-xl md:text-2xl text-white/80 max-w-2xl font-light leading-relaxed mb-12">
              Association culturelle dédiée à la valorisation, la transmission et la promotion du patrimoine culturel et artistique camerounais.
            </motion.p>
            
            <motion.div variants={itemVariant} className="flex flex-col sm:flex-row gap-6">
              <Button data-testid="button-discover" size="lg" className="bg-[var(--gold)] text-black hover:bg-white rounded-none font-bold text-sm tracking-widest uppercase px-8 h-14" onClick={() => scrollTo("a-propos")}>
                Découvrir l'association
              </Button>
              <Button data-testid="button-join" size="lg" variant="outline" className="bg-transparent text-white border-[var(--gold)] border-2 hover:bg-[var(--gold)] hover:text-black rounded-none font-bold text-sm tracking-widest uppercase px-8 h-14" onClick={() => scrollTo("contact")}>
                Nous rejoindre
              </Button>
            </motion.div>
          </motion.div>
        </motion.div>

        <motion.div 
          className="absolute bottom-12 left-1/2 -translate-x-1/2 z-10 text-[var(--gold)] cursor-pointer"
          animate={{ y: [0, 15, 0] }}
          transition={{ repeat: Infinity, duration: 2, ease: "easeInOut" }}
          onClick={() => scrollTo("a-propos")}
          data-testid="button-scroll-down"
        >
          <ChevronDown size={32} />
        </motion.div>
      </section>

      {/* 3. MANIFESTO / PREAMBULE BANNER */}
      <section className="w-full bg-[var(--background)] border-y border-white/5 relative overflow-hidden">
        <div className="absolute inset-0 opacity-[0.02]" style={{ backgroundImage: 'radial-gradient(circle at center, white 1px, transparent 1px)', backgroundSize: '24px 24px' }}></div>
        <div className="container mx-auto px-6 py-24 relative z-10">
          <div className="max-w-4xl mx-auto text-center">
            <div className="w-16 h-[2px] bg-[var(--gold)] mx-auto mb-12"></div>
            <p className="text-2xl md:text-4xl font-serif italic text-white/90 leading-relaxed font-light">
              "Les langues, les mœurs, les cultures, les sciences sont importées et construisent une culture de la consommation des valeurs et produits extérieurs. Comment se réapproprier notre culture pour construire nos nations ? Telle est la problématique majeure dont la solution se retrouve dans le projet PATRIE ART."
            </p>
            <div className="w-16 h-[2px] bg-[var(--gold)] mx-auto mt-12"></div>
          </div>
        </div>
      </section>

      {/* 4. À PROPOS */}
      <AnimatedSection id="a-propos" className="py-32 bg-[var(--background)]">
        <div className="container mx-auto px-6">
          <div className="grid lg:grid-cols-2 gap-16 items-center">
            <div className="order-2 lg:order-1 space-y-8">
              <motion.div variants={fadeSlideUp}>
                <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">QUI SOMMES-NOUS</h4>
                <h2 className="font-display text-4xl md:text-5xl text-white leading-tight">
                  Patrie Art, le lieu de construction de la mémoire camerounaise
                </h2>
              </motion.div>
              
              <motion.div variants={fadeSlideUp} className="space-y-6 text-white/70 text-lg leading-relaxed font-light">
                <p>
                  Patrie Art est une association culturelle, un fournisseur de prestations de services culturels, un festival d'art traditionnel, une vitrine culturelle, sociale et économique, et un idéal de construction de l'identité africaine en général et camerounaise en particulier.
                </p>
                <p>
                  Depuis 2013, Patrie Art est le lieu de construction de la mémoire camerounaise. Se servant de la valorisation et de la sensibilisation des cultures nationales via la danse, cette noble ambition offre un espace souverain des différents peuples africains pour en devenir des nations aujourd'hui.
                </p>
                <p>
                  Fondation jeune et citoyenne, Patrie Art réunit des acteurs culturels venant de différentes zones du pays autour de valeurs communes d'intégrité, de partage et de travail.
                </p>
              </motion.div>

              <motion.div variants={fadeSlideUp} className="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-8 border-t border-white/10">
                <div>
                  <div className="text-[var(--gold)] font-display text-2xl font-bold mb-1">2013</div>
                  <div className="text-white/60 text-sm uppercase tracking-wider">Année de fondation</div>
                </div>
                <div>
                  <div className="text-[var(--gold)] font-display text-2xl font-bold mb-1">4 pays</div>
                  <div className="text-white/60 text-sm uppercase tracking-wider">Cameroun, CI, Gabon, Tchad</div>
                </div>
                <div>
                  <div className="text-[var(--gold)] font-display text-2xl font-bold mb-1">31 compagnies</div>
                  <div className="text-white/60 text-sm uppercase tracking-wider">Dans notre répertoire</div>
                </div>
              </motion.div>
            </div>
            
            <motion.div variants={fadeSlideUp} className="order-1 lg:order-2 relative">
              <div className="relative rounded-sm overflow-hidden border border-[var(--gold)]/20 p-2">
                <Image 
                  src="/images/about.png" 
                  alt="Association Patrie Art" 
                  width={1200} 
                  height={900} 
                  className="w-full h-auto rounded-sm object-cover aspect-[4/3]"
                />
              </div>
            </motion.div>
          </div>
        </div>
      </AnimatedSection>

      {/* 5. REAL ACHIEVEMENTS */}
      <AnimatedSection className="py-24 bg-[var(--card)] relative border-y border-white/5">
        <div className="absolute top-0 left-0 w-full h-[3px] flex">
          <div className="h-full flex-1 bg-[var(--green)]"></div>
          <div className="h-full flex-1 bg-[var(--red)]"></div>
          <div className="h-full flex-1 bg-[var(--gold)]"></div>
        </div>
        
        <div className="container mx-auto px-6">
          <motion.div variants={fadeSlideUp} className="text-center mb-16">
            <h2 className="font-display text-3xl md:text-5xl text-white">Ce que nous avons accompli</h2>
          </motion.div>

          <div className="grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12">
            {[
              { num: 5, label: "Compétitions Patrie Art organisées" },
              { num: 9, label: "Actes de la Nuit du Patrimoine" },
              { num: 1300, label: "Personnes sensibilisées" },
              { num: 27, label: "Grands ateliers organisés" },
              { num: 31, label: "Compagnies au répertoire" },
              { num: 200, label: "Danseurs traditionnels" },
              { num: 26, label: "Établissements scolaires" },
              { num: 13, label: "Orphelinats accompagnés" },
            ].map((stat, i) => (
              <motion.div key={i} variants={itemVariant} className="text-center">
                <div className="font-display text-5xl md:text-6xl font-black text-[var(--gold)] mb-4">
                  <AnimatedNumber value={stat.num} />
                </div>
                <div className="text-white/80 text-sm md:text-base font-medium tracking-wide uppercase">
                  {stat.label}
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </AnimatedSection>

      {/* 6. NOS MISSIONS */}
      <AnimatedSection id="missions" className="py-32 bg-[#02120b]"> {/* Very dark green tint */}
        <div className="container mx-auto px-6">
          <motion.div variants={fadeSlideUp} className="text-center mb-20">
            <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">NOS MISSIONS</h4>
            <h2 className="font-display text-4xl md:text-5xl text-white">Notre Vocation</h2>
          </motion.div>

          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            {[
              { title: "La prise en compte des pratiques en amateur", icon: Users },
              { title: "La professionnalisation des artistes", icon: Award },
              { title: "La découverte de nouveaux talents", icon: Star },
              { title: "L'innovation dans les arts traditionnels", icon: Music },
              { title: "La diversité culturelle", icon: Globe },
              { title: "La diversité des pratiques traditionnelles", icon: BookOpen },
            ].map((mission, i) => (
              <motion.div 
                key={i} 
                variants={itemVariant}
                className="glass-card p-8 hover-card-lift relative overflow-hidden group"
              >
                <div className="absolute top-0 right-0 p-6 text-[var(--gold)]/10 font-display text-6xl font-black transition-colors group-hover:text-[var(--gold)]/20">
                  0{i + 1}
                </div>
                <mission.icon className="text-[var(--gold)] w-10 h-10 mb-6" />
                <h3 className="text-xl font-bold text-white leading-snug relative z-10">{mission.title}</h3>
              </motion.div>
            ))}
          </div>

          <motion.div variants={fadeSlideUp} className="mt-12 glass-card p-8 border-l-4 border-l-[var(--gold)]">
            <h3 className="text-[var(--gold)] font-bold tracking-wider uppercase mb-4 text-sm">Missions Sociales</h3>
            <ul className="space-y-4 text-white/80">
              <li className="flex items-start gap-4">
                <ShieldCheck className="text-[var(--gold)] shrink-0 w-6 h-6" />
                <span className="text-lg">Le lien social et le métissage culturel intergénérationnel</span>
              </li>
              <li className="flex items-start gap-4">
                <ShieldCheck className="text-[var(--gold)] shrink-0 w-6 h-6" />
                <span className="text-lg">La lutte contre l'acculturation de la jeune génération</span>
              </li>
            </ul>
          </motion.div>
        </div>
      </AnimatedSection>

      <Divider />

      {/* 7. NOS SERVICES */}
      <AnimatedSection id="services" className="py-32 bg-[var(--card)]">
        <div className="container mx-auto px-6">
          <motion.div variants={fadeSlideUp} className="mb-20">
            <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">NOS SERVICES</h4>
            <h2 className="font-display text-4xl md:text-5xl text-white">Ce que nous offrons</h2>
          </motion.div>

          <div className="space-y-6">
            {[
              {
                title: "Formation et initiation à la danse patrimoniale",
                desc: "Pour tous les âges, avec une concentration sur les jeunes. Cours dans les établissements primaires et secondaires, au Centre Culturel Camerounais, à l'Institut Français, au Laboratoire OTHNI."
              },
              {
                title: "Spectacles vivants — La Nuit du Patrimoine & Retour aux Sources",
                desc: "Création de spectacles axés sur la sensibilisation au retour aux sources."
              },
              {
                title: "Apprentissage des dialectes",
                desc: "Via notre application PATRIE ART en cours de création."
              },
              {
                title: "Diffusion de spectacles",
                desc: "Via notre chaîne YouTube et notre site internet."
              },
              {
                title: "Prestations en danses et percussions",
                desc: "Via notre répertoire de compagnies de danse du Cameroun. Spectacles adaptés à vos événements."
              }
            ].map((service, i) => (
              <motion.div 
                key={i} 
                variants={itemVariant}
                className="flex flex-col md:flex-row gap-8 glass-card p-8 md:p-10 items-center hover-card-lift group"
              >
                <div className="font-display text-5xl md:text-7xl font-black text-transparent bg-clip-text" style={{ WebkitTextStroke: '1px var(--gold)' }}>
                  0{i + 1}
                </div>
                <div className="h-full w-[1px] bg-white/10 hidden md:block"></div>
                <div className="flex-1 text-center md:text-left">
                  <h3 className="font-display text-2xl text-white mb-4">{service.title}</h3>
                  <p className="text-white/70 text-lg font-light leading-relaxed">{service.desc}</p>
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </AnimatedSection>

      {/* 8. NOS VALEURS */}
      <AnimatedSection id="valeurs" className="w-full flex flex-col md:flex-row border-y border-white/10">
        {[
          { title: "INTÉGRITÉ", bg: "bg-[var(--background)]" },
          { title: "PARTAGE", bg: "bg-[#0d0d0d]" },
          { title: "TRAVAIL", bg: "bg-[var(--card)]" }
        ].map((val, i) => (
          <motion.div 
            key={i} 
            variants={itemVariant}
            className={`flex-1 py-32 px-8 flex items-center justify-center ${val.bg} relative overflow-hidden group`}
          >
            <div className="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-t from-[var(--gold)]/10 to-transparent"></div>
            <h3 className="font-display text-4xl lg:text-6xl xl:text-7xl font-black text-white/90 tracking-tighter group-hover:text-[var(--gold)] transition-colors duration-500">
              {val.title}
            </h3>
          </motion.div>
        ))}
      </AnimatedSection>

      {/* 9. NOS PROJETS */}
      <AnimatedSection id="projets" className="py-32 bg-[var(--background)]">
        <div className="container mx-auto px-6">
          <motion.div variants={fadeSlideUp} className="mb-20 text-center">
            <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">NOS PROJETS</h4>
            <h2 className="font-display text-4xl md:text-5xl text-white mb-6">Des programmes structurants</h2>
            <p className="text-white/60 text-xl font-light max-w-2xl mx-auto">au service de la culture camerounaise</p>
          </motion.div>

          <div className="space-y-12">
            {/* Flagship Project */}
            <motion.div variants={itemVariant} className="relative rounded-none overflow-hidden group border border-[var(--gold)]/30">
              <div className="absolute inset-0 bg-black/60 group-hover:bg-black/40 transition-colors duration-500 z-10"></div>
              <Image src="/images/festival.png" alt="La Nuit du Patrimoine" width={1920} height={600} className="w-full h-[600px] object-cover scale-105 group-hover:scale-100 transition-transform duration-1000" />
              
              <div className="absolute inset-0 z-20 flex flex-col justify-end p-8 md:p-16">
                <div className="inline-block px-4 py-1 bg-[var(--red)] text-white font-bold text-xs tracking-widest uppercase mb-6 w-max">
                  ACTE 9 - 2025
                </div>
                <h3 className="font-display text-4xl md:text-6xl text-white font-black mb-6">LA NUIT DU PATRIMOINE</h3>
                <p className="text-white/90 text-lg md:text-xl font-light max-w-3xl leading-relaxed mb-8">
                  Un programme d'exposition, de conférences, de débats et de spectacles de danses patrimoniales. La 9ᵉ édition a rassemblé plus de 2 000 participants sur 7 sites pendant 6 jours.
                </p>
                <div className="pt-6 border-t border-white/20">
                  <p className="text-[var(--gold)] text-sm uppercase tracking-wider font-bold mb-2">Partenaires Majeurs</p>
                  <p className="text-white/70 text-sm font-light">Institut Français du Cameroun · Mairie de Douala · Chefferie Supérieure du Canton de Deido · Brasseries du Cameroun · SGMC · Port Autonome de Douala</p>
                </div>
              </div>
            </motion.div>

            {/* Other Projects */}
            <div className="grid md:grid-cols-3 gap-8">
              {[
                {
                  title: "RETOUR AUX SOURCES",
                  desc: "Un spectacle de danse traditionnelle produit par Patrie Art, organisé chaque trimestre. Trois jours d'atelier avec un chorégraphe, suivi d'une restitution publique."
                },
                {
                  title: "NOTRE CULTURE À L'ÉCOLE",
                  desc: "Proposé dans les établissements primaires et secondaires, ce projet permet aux élèves d'entrer dans la valorisation et la connaissance de leur patrimoine culturel. Déjà présent dans 26 établissements scolaires."
                },
                {
                  title: "10 000 KM DE CULTURE",
                  desc: "Un voyage à travers 73% du Cameroun pour découvrir, former et sensibiliser les populations jeunes sur l'importance de la protection du patrimoine et du retour aux sources."
                }
              ].map((proj, i) => (
                <motion.div key={i} variants={itemVariant} className="glass-card p-8 border-t-4 border-t-[var(--green)] hover-card-lift">
                  <h3 className="font-display text-2xl text-white mb-6 leading-snug">{proj.title}</h3>
                  <p className="text-white/70 font-light leading-relaxed">{proj.desc}</p>
                </motion.div>
              ))}
            </div>
          </div>
        </div>
      </AnimatedSection>

      <Divider />

      {/* 10. L'ÉQUIPE */}
      <AnimatedSection id="equipe" className="py-32 bg-[var(--background)]">
        <div className="container mx-auto px-6">
          <motion.div variants={fadeSlideUp} className="text-center mb-20">
            <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">NOTRE ÉQUIPE</h4>
            <h2 className="font-display text-4xl md:text-5xl text-white mb-6">Un leadership participatif</h2>
          </motion.div>

          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
            {[
              { name: "CHAMPLEINS LUDOVIC NGAHENOU", role: "Président", desc: "Promoteur et entrepreneur culturel / Artiste danseur-chorégraphe / Juriste", img: "/images/team_1.png" },
              { name: "EFOULOU Petu Martial Heinrich", role: "Directeur de projet", desc: "Artiste danseur chorégraphe / Président compagnie La Fokamaise / Administrateur", img: "/images/team_2.png" },
              { name: "TANKOUA RODRIGUEZ", role: "Directeur Technique & Artistique", desc: "Artiste danseur chorégraphe, metteur en scène / Anthropologue", img: "/images/team_3.png" },
              { name: "FLORA COULA HOUANG", role: "Secrétaire Général", desc: "Artiste chanteuse / Manager" },
              { name: "MBANDJALI MIKE IVAN", role: "Gestionnaire Projets Formation", desc: "Artiste danseur chorégraphe / Administrateur" },
              { name: "MAKOUO JOYCE", role: "Comptable", desc: "Passionnée de danse / Comptable" },
              { name: "SEULEUN YEMENEN Rania", role: "Gestionnaire NDP & Retour aux Sources", desc: "Danseuse / Médecin" },
              { name: "MOUNBE ANATOLE", role: "Juriste", desc: "Juriste / Danseur" },
              { name: "KAMDEM EDDY", role: "Membre", desc: "Professeur de lycée / Danseur et chorégraphe" },
            ].map((member, i) => (
              <motion.div 
                key={i} 
                variants={itemVariant}
                className="glass-card p-8 flex flex-col items-center text-center hover-card-lift group border-b-2 border-b-transparent hover:border-b-[var(--gold)] transition-all"
              >
                {member.img ? (
                  <div className="relative w-32 h-32 rounded-full overflow-hidden mb-6 border-2 border-white/10 group-hover:border-[var(--gold)] transition-colors">
                    <Image src={member.img} alt={member.name} fill className="object-cover grayscale group-hover:grayscale-0 transition-all duration-500" />
                  </div>
                ) : (
                  <div className="w-24 h-24 rounded-full bg-[var(--card)] border border-[var(--gold)]/30 flex items-center justify-center mb-6">
                    <span className="font-display text-2xl text-[var(--gold)] font-bold">
                      {member.name.split(' ').map(n => n[0]).join('').substring(0, 2)}
                    </span>
                  </div>
                )}
                <h3 className="font-display text-lg text-white font-bold mb-2 uppercase">{member.name}</h3>
                <p className="text-[var(--gold)] font-bold text-sm tracking-wider uppercase mb-4">{member.role}</p>
                <p className="text-white/60 text-sm font-light leading-relaxed">{member.desc}</p>
              </motion.div>
            ))}
          </div>
        </div>
      </AnimatedSection>

      {/* 11. RECONNAISSANCE & PARTENAIRES */}
      <AnimatedSection className="py-32 bg-[#02120b] border-y border-white/5">
        <div className="container mx-auto px-6 text-center">
          <motion.div variants={fadeSlideUp} className="mb-16">
            <h2 className="font-display text-3xl md:text-4xl text-white">Ils nous font confiance</h2>
          </motion.div>

          <motion.div variants={itemVariant} className="mb-20">
            <h3 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-8">PARTENAIRES</h3>
            <div className="flex flex-wrap justify-center gap-4">
              {[
                "Institut Français du Cameroun", "Mairie de Douala", "Ministère des Arts et de la Culture", 
                "Maison de la Culture et de la Danse", "Conseil International de la Danse", 
                "Chefferie Supérieure du Canton de Deido", "Brasseries du Cameroun", "SGMC", "Port Autonome de Douala"
              ].map((partner, i) => (
                <div key={i} className="px-6 py-3 border border-[var(--gold)]/40 rounded-full text-white/80 text-sm tracking-wider uppercase hover:bg-[var(--gold)] hover:text-black transition-colors cursor-default">
                  {partner}
                </div>
              ))}
            </div>
          </motion.div>

          <motion.div variants={itemVariant} className="mb-20">
            <h3 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-8">PRÉSENCE INTERNATIONALE</h3>
            <div className="flex flex-wrap justify-center gap-4">
              {[
                "Cité Internationale des Arts, Paris", "Festival Africa 20/20, Paris", "Spring Festival 2020, Chine", 
                "Rencontres Chorégraphiques d'Abidjan", "Festival Danse l'Afrique Danse, CI", 
                "Festival FOTRAC, Guinée", "Formation COMPTO'ART 54", "Festival SAISIS TA CHANCE"
              ].map((pres, i) => (
                <div key={i} className="px-6 py-3 border border-white/20 rounded-full text-white/70 text-sm hover:border-white/50 transition-colors cursor-default">
                  {pres}
                </div>
              ))}
            </div>
          </motion.div>

          <motion.div variants={itemVariant}>
            <div className="inline-flex items-center justify-center gap-3 px-8 py-4 border-2 border-[var(--gold)] bg-[var(--gold)]/10 text-[var(--gold)] rounded-none">
              <Award size={24} />
              <span className="font-display font-bold uppercase tracking-wider">2x Meilleur Projet Culturel au Cameroun (2017 & 2020)</span>
            </div>
          </motion.div>
        </div>
      </AnimatedSection>

      {/* 12. LES CIBLES */}
      <AnimatedSection className="py-24 bg-[var(--background)] overflow-hidden">
        <div className="container mx-auto px-6 text-center">
          <motion.div variants={fadeSlideUp} className="mb-12">
            <h2 className="font-display text-3xl md:text-4xl text-white">Nos Cibles</h2>
          </motion.div>
          <motion.div variants={itemVariant} className="flex flex-wrap justify-center gap-3 max-w-4xl mx-auto">
            {[
              "Membres des gouvernements africains", "Sociétés Civiles", "Touristes", 
              "Particuliers amoureux de l'Afrique", "Médias", "Entreprises", 
              "Mécènes", "Sponsors", "Danseurs", "Ambassadeurs", "Populations", 
              "Chefferies traditionnelles", "Promoteurs culturels", "Associations culturelles", "Établissements scolaires"
            ].map((c, i) => (
              <span key={i} className="px-5 py-2 glass-card text-white/80 text-sm hover:text-[var(--gold)] transition-colors cursor-default">
                {c}
              </span>
            ))}
          </motion.div>
        </div>
      </AnimatedSection>

      {/* 13. OBJECTIFS */}
      <AnimatedSection id="objectifs" className="py-32 bg-[var(--card)]">
        <div className="container mx-auto px-6">
          <motion.div variants={fadeSlideUp} className="text-center mb-20">
            <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">NOS OBJECTIFS</h4>
            <h2 className="font-display text-4xl md:text-5xl text-white">Notre Vision</h2>
          </motion.div>

          <div className="grid lg:grid-cols-2 gap-16">
            <motion.div variants={itemVariant} className="space-y-8">
              <h3 className="font-display text-2xl text-[var(--gold)] uppercase border-b border-white/10 pb-4">Objectifs Généraux</h3>
              <ul className="space-y-6 text-white/80 text-lg font-light">
                <li className="flex items-start gap-4">
                  <div className="w-2 h-2 mt-2 bg-[var(--gold)] rounded-full shrink-0"></div>
                  <p>Promouvoir, valoriser le patrimoine, les arts et la culture, motiver les artistes et la population au retour aux sources</p>
                </li>
                <li className="flex items-start gap-4">
                  <div className="w-2 h-2 mt-2 bg-[var(--gold)] rounded-full shrink-0"></div>
                  <p>Faire prendre conscience aux jeunes de l'apport des traditions dans le développement économique et social</p>
                </li>
                <li className="flex items-start gap-4">
                  <div className="w-2 h-2 mt-2 bg-[var(--gold)] rounded-full shrink-0"></div>
                  <p>La réduction du taux de chômage et l'augmentation des professionnels des arts au Cameroun</p>
                </li>
              </ul>
            </motion.div>

            <motion.div variants={itemVariant} className="space-y-8">
              <h3 className="font-display text-2xl text-[var(--gold)] uppercase border-b border-white/10 pb-4">Objectifs Spécifiques (Par an)</h3>
              <div className="grid sm:grid-cols-2 gap-6">
                <div className="glass-card p-6 border-t-[var(--green)] border-t-2">
                  <div className="font-display text-4xl font-black text-white mb-2"><AnimatedNumber value={10000} /></div>
                  <p className="text-white/60 text-sm uppercase tracking-wider">Personnes formées en danses patrimoniales</p>
                </div>
                <div className="glass-card p-6 border-t-[var(--red)] border-t-2">
                  <div className="font-display text-4xl font-black text-white mb-2"><AnimatedNumber value={50} /></div>
                  <p className="text-white/60 text-sm uppercase tracking-wider">Emplois directs de formateurs créés</p>
                </div>
                <div className="glass-card p-6 border-t-[var(--gold)] border-t-2">
                  <div className="font-display text-4xl font-black text-white mb-2"><AnimatedNumber value={35} /></div>
                  <p className="text-white/60 text-sm uppercase tracking-wider">Spectacles produits (15 directs / 20 indirects)</p>
                </div>
                <div className="glass-card p-6 border-t-white border-t-2">
                  <div className="font-display text-4xl font-black text-white mb-2"><AnimatedNumber value={5000} /></div>
                  <p className="text-white/60 text-sm uppercase tracking-wider">Personnes éduquées à leurs traditions</p>
                </div>
              </div>
            </motion.div>
          </div>
        </div>
      </AnimatedSection>

      <Divider />

      {/* 14. CONTACT */}
      <AnimatedSection id="contact" className="py-32 bg-[var(--background)]">
        <div className="container mx-auto px-6">
          <div className="grid lg:grid-cols-2 gap-16 max-w-6xl mx-auto">
            <motion.div variants={fadeSlideUp}>
              <h4 className="text-[var(--gold)] text-sm font-bold tracking-[0.2em] uppercase mb-4">NOUS CONTACTER</h4>
              <h2 className="font-display text-4xl md:text-5xl text-white mb-10">Restons en lien</h2>
              
              <div className="space-y-8">
                <div className="flex items-center gap-6 group">
                  <div className="w-14 h-14 border border-[var(--gold)]/30 rounded-none flex items-center justify-center text-[var(--gold)] group-hover:bg-[var(--gold)] group-hover:text-black transition-colors">
                    <Phone size={24} />
                  </div>
                  <div>
                    <p className="text-white text-lg font-medium tracking-wider">+237 656-855-822</p>
                    <p className="text-white text-lg font-medium tracking-wider">+237 671-868-108</p>
                  </div>
                </div>
                
                <div className="flex items-center gap-6 group">
                  <div className="w-14 h-14 border border-[var(--gold)]/30 rounded-none flex items-center justify-center text-[var(--gold)] group-hover:bg-[var(--gold)] group-hover:text-black transition-colors">
                    <Mail size={24} />
                  </div>
                  <div>
                    <p className="text-white text-lg font-medium tracking-wider">artpatrie@gmail.com</p>
                  </div>
                </div>

                <div className="flex items-center gap-6 group">
                  <div className="w-14 h-14 border border-[var(--gold)]/30 rounded-none flex items-center justify-center text-[var(--gold)] group-hover:bg-[var(--gold)] group-hover:text-black transition-colors">
                    <MapPin size={24} />
                  </div>
                  <div>
                    <p className="text-white text-lg font-medium tracking-wider uppercase">Douala, Cameroun</p>
                  </div>
                </div>

                <div className="flex items-center gap-6 group">
                  <div className="w-14 h-14 border border-[var(--gold)]/30 rounded-none flex items-center justify-center text-[var(--gold)] group-hover:bg-[#1877F2] group-hover:border-[#1877F2] group-hover:text-white transition-colors cursor-pointer" data-testid="link-facebook">
                    <Facebook size={24} />
                  </div>
                  <div>
                    <p className="text-white text-lg font-medium tracking-wider cursor-pointer hover:text-[#1877F2] transition-colors" data-testid="link-facebook-text">Patrie Art</p>
                  </div>
                </div>
              </div>
            </motion.div>

            <motion.div variants={fadeSlideUp} className="glass-card p-8 md:p-10 border-[var(--gold)]/20">
              <form className="space-y-6" onSubmit={(e) => { 
                e.preventDefault(); 
                toast({
                  title: "Message envoyé",
                  description: "Merci de nous avoir contactés. Nous vous répondrons bientôt.",
                });
                (e.target as HTMLFormElement).reset();
              }} data-testid="form-contact">
                <div>
                  <label className="block text-white/60 text-sm font-bold uppercase tracking-wider mb-2">Nom complet</label>
                  <input type="text" data-testid="input-name" required className="w-full bg-black/50 border border-white/10 rounded-none px-4 py-3 text-white focus:outline-none focus:border-[var(--gold)] transition-colors" />
                </div>
                <div>
                  <label className="block text-white/60 text-sm font-bold uppercase tracking-wider mb-2">Email</label>
                  <input type="email" data-testid="input-email" required className="w-full bg-black/50 border border-white/10 rounded-none px-4 py-3 text-white focus:outline-none focus:border-[var(--gold)] transition-colors" />
                </div>
                <div>
                  <label className="block text-white/60 text-sm font-bold uppercase tracking-wider mb-2">Objet</label>
                  <input type="text" data-testid="input-subject" required className="w-full bg-black/50 border border-white/10 rounded-none px-4 py-3 text-white focus:outline-none focus:border-[var(--gold)] transition-colors" />
                </div>
                <div>
                  <label className="block text-white/60 text-sm font-bold uppercase tracking-wider mb-2">Message</label>
                  <textarea required data-testid="input-message" rows={4} className="w-full bg-black/50 border border-white/10 rounded-none px-4 py-3 text-white focus:outline-none focus:border-[var(--gold)] transition-colors resize-none"></textarea>
                </div>
                <Button type="submit" data-testid="button-submit-contact" className="w-full bg-[var(--gold)] text-black hover:bg-white rounded-none font-bold text-sm tracking-widest uppercase h-14">
                  Envoyer
                </Button>
              </form>
            </motion.div>
          </div>
        </div>
      </AnimatedSection>

      {/* 15. FOOTER */}
      <footer className="bg-[#050505] pt-20 border-t border-white/5 relative">
        <div className="absolute top-0 left-0 w-full h-[3px] flex">
          <div className="h-full flex-1 bg-[var(--green)]"></div>
          <div className="h-full flex-1 bg-[var(--red)]"></div>
          <div className="h-full flex-1 bg-[var(--gold)]"></div>
        </div>
        
        <div className="container mx-auto px-6 pb-12">
          <div className="grid md:grid-cols-3 gap-12 border-b border-white/10 pb-12 mb-8">
            <div>
              <div className="flex items-center gap-3 mb-6" data-testid="link-footer-home" onClick={() => window.scrollTo(0, 0)}>
                <Image src={logoPath} alt="Patrie Art Logo" width={48} height={48} className="object-contain" />
                <span className="font-display font-bold text-2xl tracking-wider text-white">
                  PATRIE ART
                </span>
              </div>
              <p className="text-white/60 font-light leading-relaxed max-w-sm">
                Association culturelle dédiée à la valorisation, la transmission et la promotion du patrimoine culturel et artistique camerounais.
              </p>
            </div>
            
            <div>
              <h4 className="font-display text-lg text-white mb-6 uppercase">Navigation</h4>
              <ul className="space-y-3 text-white/60 font-light">
                {navLinks.map(l => (
                  <li key={l.id}>
                    <button data-testid={`link-footer-${l.id}`} onClick={() => scrollTo(l.id)} className="hover:text-[var(--gold)] transition-colors uppercase text-sm tracking-wider">{l.name}</button>
                  </li>
                ))}
              </ul>
            </div>

            <div>
              <h4 className="font-display text-lg text-white mb-6 uppercase">Contact</h4>
              <ul className="space-y-3 text-white/60 font-light">
                <li className="flex items-center gap-3">
                  <Phone size={16} className="text-[var(--gold)]" />
                  <span>+237 656-855-822</span>
                </li>
                <li className="flex items-center gap-3">
                  <Mail size={16} className="text-[var(--gold)]" />
                  <span>artpatrie@gmail.com</span>
                </li>
                <li className="flex items-center gap-3">
                  <MapPin size={16} className="text-[var(--gold)]" />
                  <span>Douala, Cameroun</span>
                </li>
              </ul>
            </div>
          </div>

          <div className="text-center space-y-2">
            <p className="text-white/40 text-sm tracking-wider uppercase font-bold">
              © 2025 Patrie Art. Tous droits réservés.
            </p>
            <p className="text-white/30 text-xs tracking-widest uppercase">
              Lancé en 2013 à Douala · Présent en 4 pays
            </p>
          </div>
        </div>
      </footer>
    </div>
  );
}

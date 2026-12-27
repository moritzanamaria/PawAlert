import { Routes, Route, Navigate } from "react-router-dom"
import Pocetna from "./pages/Home"
import PrijavePregled from "./pages/prijave/PrijavePregled"
import PrijavaNova from "./pages/prijave/PrijavaNova"
import PrijavaPromjena from "./pages/prijave/PrijavaPromjena"
import TipoviIVrstePregled from "./pages/tipovi_vrste/TipoviIVrstePregled"
import TipNovi from "./pages/tipovi_vrste/TipNovi"
import TipPromjena from "./pages/tipovi_vrste/TipPromjena"
import VrstaNova from "./pages/tipovi_vrste/VrstaNova"
import VrstaPromjena from "./pages/tipovi_vrste/VrstaPromjena"
import TragPregled from "./pages/tragovi/TragPregled"
import TragNovi from "./pages/tragovi/TragNovi"
import TragPromjena from "./pages/tragovi/TragPromjena"
import Navbar from "./components/Navbar"
import { IME_APLIKACIJE, RouteNames } from "./constants"
import Katalog from "./pages/Katalog"
import DetaljiSlucaja from "./pages/DetaljiSlucaja"
import GeneriranjePodataka from "./pages/GeneriranjePodataka"
import ScrollToTop from "./components/ScrollToTop";
import { Container } from "react-bootstrap"
import OznakePregled from "./pages/oznake/OznakePregled"
import OznakaNova from "./pages/oznake/OznakaNova"
import OznakaPromjena from "./pages/oznake/OznakaPromjena"
import OperaterPregled from './pages/operateri/OperaterPregled'
import OperaterNovi from './pages/operateri/OperaterNovi'
import OperaterPromjena from './pages/operateri/OperaterPromjena'
import OperaterPromjenaLozinke from './pages/operateri/OperaterPromjenaLozinke'
import Login from './pages/login/Login'
import Registracija from './pages/registracija/Registracija'
import NadzornaPloca from './pages/NadzornaPloca'
import MojProfil from './pages/MojProfil'
import LoadingSpinner from "./components/LoadingSpinner"
import PotvrdaModal from './components/PotvrdaModal'
import NaslovStranice from './components/NaslovStranice'
import RequireAuth from './components/RequireAuth'
import ForgotPassword from './pages/password/ForgotPassword'
import ResetPassword from './pages/password/ResetPassword'
import VerifyEmailBanner from './components/VerifyEmailBanner'

export default function App() {

  return (
    <>
      <a href="#sadrzaj" className="pa-preskoci">Preskoči na sadržaj</a>
      <LoadingSpinner />
      <PotvrdaModal />
      <Container>
        <ScrollToTop />
        <Navbar />
        <main id="sadrzaj" tabIndex={-1}>
          <NaslovStranice />
          <VerifyEmailBanner />
          <Routes>
            <Route path="*" element={<Navigate to={RouteNames.HOME} replace />} />
            <Route path={RouteNames.HOME} element={<Pocetna />} />
            <Route path={RouteNames.KATALOG} element={<Katalog />} />
            <Route path={RouteNames.LOGIN} element={<Login />} />
            <Route path={RouteNames.REGISTRACIJA} element={<Registracija />} />
            <Route path={RouteNames.FORGOT_PASSWORD} element={<ForgotPassword />} />
            <Route path={RouteNames.RESET_PASSWORD} element={<ResetPassword />} />
            <Route path={RouteNames.DETALJI_SLUCAJA} element={<DetaljiSlucaja />} />

            <Route element={<RequireAuth />}>
              <Route path={RouteNames.PRIJAVA_NOVA} element={<PrijavaNova />} />
              <Route path={RouteNames.PRIJAVA_PROMJENA} element={<PrijavaPromjena />} />
              <Route path={RouteNames.TRAG_NOVI} element={<TragNovi />} />
              <Route path={RouteNames.OZNAKA_NOVA} element={<OznakaNova />} />
              <Route path={RouteNames.OZNAKA_PROMJENA} element={<OznakaPromjena />} />
              <Route path={RouteNames.TRAG_PROMJENA} element={<TragPromjena />} />
              <Route path={RouteNames.TIP_NOVI} element={<TipNovi />} />
              <Route path={RouteNames.TIP_PROMJENA} element={<TipPromjena />} />
              <Route path={RouteNames.VRSTA_NOVA} element={<VrstaNova />} />
              <Route path={RouteNames.VRSTA_PROMJENA} element={<VrstaPromjena />} />
              <Route path={RouteNames.MOJ_PROFIL} element={<MojProfil />} />
            </Route>

            <Route element={<RequireAuth role="admin" />}>
              <Route path={RouteNames.NADZORNA_PLOCA} element={<NadzornaPloca />} />
              <Route path={RouteNames.TIPOVI_I_VRSTE_PREGLED} element={<TipoviIVrstePregled />} />
              <Route path={RouteNames.PRIJAVE_PREGLED} element={<PrijavePregled />} />
              <Route path={RouteNames.TRAG_PREGLED} element={<TragPregled />} />
              <Route path={RouteNames.OZNAKE_PREGLED} element={<OznakePregled />} />
              <Route path={RouteNames.OPERATERI} element={<OperaterPregled />} />
              <Route path={RouteNames.OPERATERI_NOVI} element={<OperaterNovi />} />
              <Route path={RouteNames.OPERATERI_PROMJENA} element={<OperaterPromjena />} />
              <Route path={RouteNames.OPERATERI_PROMJENA_LOZINKE} element={<OperaterPromjenaLozinke />} />
              <Route path={RouteNames.GENERIRANJE_PODATAKA} element={<GeneriranjePodataka />} />
            </Route>
          </Routes>

        </main>

        <hr />
        <footer> &copy; {IME_APLIKACIJE}
        </footer>
      </Container>
    </>
  )
}

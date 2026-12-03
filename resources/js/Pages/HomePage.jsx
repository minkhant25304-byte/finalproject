import Nav from "./layouts/Nav";
import Footer from "./layouts/Footer";
import HeroSlider from "./HeroSlider";
import Category from "./Category";
import PopularProduct from "./PopularProduct";
import ProductPage from "./ProductPage";

export default function HomePage() {
    return(
        <>
        <Nav />
        <HeroSlider />
        <Category />
        <PopularProduct />
        <Footer />
        </>
    )
}
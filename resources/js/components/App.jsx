import { BrowserRouter, Routes, Route } from "react-router-dom";

import Login from "./Login";

/* ADMIN */
import Dashboard from "./admin/Dashboard";
import Vendors from "./admin/Vendors";
import OffersAdmin from "./admin/Offers";
import ApplicationsAdmin from "./admin/Applications";

/* CUSTOMER */
import Offers from "./customer/Offers";
import Applications from "./customer/Applications";

/* POSTBACK */
import PostbackTest from "./PostbackTest";

export default function App() {
    return (
        <BrowserRouter>
            <Routes>
                <Route path="/" element={<Login />} />

                {/* ADMIN */}
                <Route path="/admin" element={<Dashboard />} />
                <Route path="/admin/vendors" element={<Vendors />} />
                <Route path="/admin/offers" element={<OffersAdmin />} />
                <Route path="/admin/applications" element={<ApplicationsAdmin />} />

                {/* CUSTOMER */}
                <Route path="/offers" element={<Offers />} />
                <Route path="/applications" element={<Applications />} />

                {/* TEST */}
                <Route path="/postback-test" element={<PostbackTest />} />
            </Routes>
        </BrowserRouter>
    );
}
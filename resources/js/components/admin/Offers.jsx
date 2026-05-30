import { useEffect,useState } from "react";
import api from "../../api";

export default function Offers(){
    const [offers,setOffers]=useState([]);
    const token = localStorage.getItem("token");

    useEffect(()=>{
        api.get("/admin/offers",{headers:{Authorization:`Bearer ${token}`}})
        .then(res=>setOffers(res.data.data));
    },[]);

    return (
        <div>
            <h2>All Offers</h2>

            {offers.map(o=>(
                <div key={o.id}>
                    {o.title} - {o.status}
                </div>
            ))}
        </div>
    );
}
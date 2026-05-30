import { useEffect,useState } from "react";
import api from "../../api";

export default function Offers(){
    const [offers,setOffers]=useState([]);
    const token = localStorage.getItem("token");

    useEffect(()=>{
        api.get("/offers",{headers:{Authorization:`Bearer ${token}`}})
        .then(res=>setOffers(res.data.data));
    },[]);

    const apply = async(id)=>{
        await api.post(`/offers/${id}/apply`,{},{
            headers:{Authorization:`Bearer ${token}`}
        });
        alert("Applied");
    }

    return (
        <div>
            <h2>Offers</h2>

            {offers.map(o=>(
                <div key={o.id}>
                    {o.title}
                    <button onClick={()=>apply(o.id)}>Apply</button>
                </div>
            ))}
        </div>
    );
}
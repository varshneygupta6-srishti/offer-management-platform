import { useEffect,useState } from "react";
import api from "../../api";

export default function Vendors(){
    const [vendors,setVendors]=useState([]);
    const [name,setName]=useState("");

    const token = localStorage.getItem("token");

    useEffect(()=>{
        api.get("/admin/vendors",{headers:{Authorization:`Bearer ${token}`}})
        .then(res=>setVendors(res.data.data));
    },[]);

    const addVendor = async ()=>{
        await api.post("/admin/vendors",{name},{
            headers:{Authorization:`Bearer ${token}`}
        });
        location.reload();
    }

    return (
        <div>
            <h2>Vendors</h2>

            <input placeholder="Vendor name" onChange={e=>setName(e.target.value)} />
            <button onClick={addVendor}>Add</button>

            {vendors.map(v=>(
                <div key={v.id}>{v.name}</div>
            ))}
        </div>
    );
}
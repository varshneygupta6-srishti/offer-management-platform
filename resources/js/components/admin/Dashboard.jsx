export default function Dashboard(){
    return (
        <div>
            <h1>Admin Dashboard</h1>

            <a href="/admin/vendors">Vendors</a><br/>
            <a href="/admin/offers">Offers</a><br/>
            <a href="/admin/applications">Applications</a><br/>
            <a href="/postback-test">Test Postback</a>
        </div>
    );
}
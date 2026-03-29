/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
package maithi;

import java.net.URL;
import org.apache.commons.io.IOUtils;
import org.json.JSONArray;
import sun.net.www.protocol.http.HttpURLConnection;

/**
 *
 * @author Admin
 */
public class clsapi {
    public JSONArray docapi(){
        try{
            String url ="http://localhost/maithi/api/xemns.php";
            JSONArray arr = new JSONArray(IOUtils.toString(new URL(url),"UTF-8"));
            return arr;
        
        }
        catch (Exception e){
            System.err.println("sai url");
            return null;
        }
    }
    public void goiurl(String myurl)
    {
        try{
              URL obj = new URL(myurl);
              HttpURLConnection con = (HttpURLConnection) obj.openConnection();
              con.setRequestMethod("GET");
              con.getResponseCode();
        
        }
        catch (Exception e){
            System.err.println("loi");
        }
    
    }
}

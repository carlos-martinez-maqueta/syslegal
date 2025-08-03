function countblank(str){var cont=0;for(var i=0;i<str.length;i++){if(str.charAt(i)==" "){cont=cont+1;}}return cont;}
function ltrim(str){if(countblank(str)==str.length){return"";}else{for(var i=0;str.charAt(i)<=" ";i++);return str.substring(i,str.length);}}
function rtrim(str){if(countblank(str)==str.length){return"";}else{for(var i=str.length-1;str.charAt(i)<=" ";i--);return str.substring(0,i+1);}}
function trim(str){return ltrim(rtrim(str));}
function valida_email(email){if(!(/^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@+([_a-zA-Z0-9-]+\.)*[a-zA-Z0-9-]{2,200}\.[a-zA-Z]{2,6}$/.test(email))){return(0);}}
function openwindow(theURL,winName,features){window.open(theURL,winName,features);}
function $(o){return document.getElementById(o);}
function $1(e){$(e).style.display='';}
function $0(e){$(e).style.display='none';}
function $v(e){return $(e).value;}
function $d(e){return $(e).style.display;}
function readCookie(name)
{var nameEQ=name+"=";var ca=document.cookie.split(';');for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ')c=c.substring(1,c.length);if(c.indexOf(nameEQ)==0)return c.substring(nameEQ.length,c.length);}
return null;}
function createCookie(name,value,days)
{if(days)
{var date=new Date();date.setTime(date.getTime()+(days*24*60*60*1000));var expires="; expires="+date.toGMTString();}
else var expires="";document.cookie=name+"="+value+expires+"; path=/";}
function createRequest()
{var r;if(window.XMLHttpRequest)r=new XMLHttpRequest();else if(window.ActiveXObject)r=new ActiveXObject("Microsoft.XMLHTTP");return r;}
function sendRequest(u,r)
{eval(r+".abort();");u=u+("&timestamp="+new Date().getTime());u=u.replace(/\"/gi,'\\\"');eval(r+".onreadystatechange = handle_"+r+";");eval(r+".open(\"GET\",\""+u+"\",true);");eval(r+".send(null)");}
function sendRequestPost(ph,pa,r)
{eval(r+".abort();");pa=pa+("&timestamp="+encodeURIComponent(new Date().getTime()));eval(r+".onreadystatechange = handle_"+r+";");eval(r+".open(\"POST\",\""+ph+"\",true);");eval(r+".setRequestHeader(\"Content-type\",\"application/x-www-form-urlencoded\");");eval(r+".setRequestHeader(\"Content-length\","+pa.length+");");eval(r+".setRequestHeader(\"Connection\",\"close\");");eval(r+".send(pa);");}
function completeRequest(r)
{if(r.readyState==4){if(r.status==200)
return"complete";else
return"error";}
else{return"loading";}}
var Class={create:function(){return function(){this.initialize.apply(this,arguments);}}}
Object.extend=function(destination,source){for(property in source)destination[property]=source[property];return destination;}
Function.prototype.bind=function(object){var __method=this;return function(){return __method.apply(object,arguments);}}
Function.prototype.bindAsEventListener=function(object){var __method=this;return function(event){__method.call(object,event||window.event);}}
function $(){if(arguments.length==1)return get$(arguments[0]);var elements=[];$c(arguments).each(function(el){elements.push(get$(el));});return elements;function get$(el){if(typeof el=='string')el=document.getElementById(el);return el;}}
if(!window.Element)var Element=new Object();Object.extend(Element,{remove:function(element){element=$(element);element.parentNode.removeChild(element);},hasClassName:function(element,className){element=$(element);if(!element)return;var hasClass=false;element.className.split(' ').each(function(cn){if(cn==className)hasClass=true;});return hasClass;},addClassName:function(element,className){element=$(element);Element.removeClassName(element,className);element.className+=' '+className;},removeClassName:function(element,className){element=$(element);if(!element)return;var newClassName='';element.className.split(' ').each(function(cn,i){if(cn!=className){if(i>0)newClassName+=' ';newClassName+=cn;}});element.className=newClassName;},cleanWhitespace:function(element){element=$(element);$c(element.childNodes).each(function(node){if(node.nodeType==3&&!/\S/.test(node.nodeValue))Element.remove(node);});},find:function(element,what){element=$(element)[what];while(element.nodeType!=1)element=element[what];return element;}});var Position={cumulativeOffset:function(element){var valueT=0,valueL=0;do{valueT+=element.offsetTop||0;valueL+=element.offsetLeft||0;element=element.offsetParent;}while(element);return[valueL,valueT];}};document.getElementsByClassName=function(className){var children=document.getElementsByTagName('*')||document.all;var elements=[];$c(children).each(function(child){if(Element.hasClassName(child,className))elements.push(child);});return elements;}
Array.prototype.each=function(func){for(var i=0;ob=this[i];i++)func(ob,i);}
function $c(array){var nArray=[];for(i=0;el=array[i];i++)nArray.push(el);return nArray;}
var fx=new Object();fx.Base=function(){};fx.Base.prototype={setOptions:function(options){this.options={duration:500,onComplete:'',transition:fx.sinoidal}
Object.extend(this.options,options||{});},step:function(){var time=(new Date).getTime();if(time>=this.options.duration+this.startTime){this.now=this.to;clearInterval(this.timer);this.timer=null;if(this.options.onComplete)setTimeout(this.options.onComplete.bind(this),10);}
else{var Tpos=(time-this.startTime)/(this.options.duration);this.now=this.options.transition(Tpos)*(this.to-this.from)+this.from;}
this.increase();},custom:function(from,to){if(this.timer!=null)return;this.from=from;this.to=to;this.startTime=(new Date).getTime();this.timer=setInterval(this.step.bind(this),13);},hide:function(){this.now=0;this.increase();},clearTimer:function(){clearInterval(this.timer);this.timer=null;}}
fx.Layout=Class.create();fx.Layout.prototype=Object.extend(new fx.Base(),{initialize:function(el,options){this.el=$(el);this.el.style.overflow="hidden";this.iniWidth=this.el.offsetWidth;this.iniHeight=this.el.offsetHeight;this.setOptions(options);}});fx.Height=Class.create();Object.extend(Object.extend(fx.Height.prototype,fx.Layout.prototype),{increase:function(){this.el.style.height=this.now+"px";},toggle:function(){if(this.el.offsetHeight>0)this.custom(this.el.offsetHeight,0);else this.custom(0,this.el.scrollHeight);}});fx.Width=Class.create();Object.extend(Object.extend(fx.Width.prototype,fx.Layout.prototype),{increase:function(){this.el.style.width=this.now+"px";},toggle:function(){if(this.el.offsetWidth>0)this.custom(this.el.offsetWidth,0);else this.custom(0,this.iniWidth);}});fx.Opacity=Class.create();fx.Opacity.prototype=Object.extend(new fx.Base(),{initialize:function(el,options){this.el=$(el);this.now=1;this.increase();this.setOptions(options);},increase:function(){if(this.now==1&&(/Firefox/.test(navigator.userAgent)))this.now=0.9999;this.setOpacity(this.now);},setOpacity:function(opacity){if(opacity==0&&this.el.style.visibility!="hidden")this.el.style.visibility="hidden";else if(this.el.style.visibility!="visible")this.el.style.visibility="visible";if(window.ActiveXObject)this.el.style.filter="alpha(opacity="+opacity*100+")";this.el.style.opacity=opacity;},toggle:function(){if(this.now>0)this.custom(1,0);else this.custom(0,1);}});fx.sinoidal=function(pos){return((-Math.cos(pos*Math.PI)/2)+0.5);}
fx.linear=function(pos){return pos;}
fx.cubic=function(pos){return Math.pow(pos,3);}
fx.circ=function(pos){return Math.sqrt(pos);}
var basicmatch=/[a-z0-9áéíóúçüñ]/i;function get_innerHTML(str,id)
{var p=str.indexOf("<"+id)+id.length+2;var innerHTML="";while(str.charAt(p)!="<")innerHTML+=str.charAt(p++);return innerHTML;}
function dl_limpia(p)
{p=p.replace(/<b class=\"dl\">/i,'');p=p.replace(/...<span class=\"dl2\">/i,'');p=p.replace(/<b class=dl>/i,'');p=p.replace(/...<span class=dl2>/i,'');p=p.replace(/<\/b>/i,'');p=p.replace(/<\/span>/i,'');return p;}
function _parse(str,id)
{var p1=str.indexOf("<"+id);if(p1!=-1)
{p1+=id.length+2;var p2=str.indexOf("</"+id+">");retstr=str.substring(p1,p2);return retstr;}
else
return"";}
function pagInicio(){var url_pi="gennio_paginicio.php";if(window.XMLHttpRequest){req_pi=new XMLHttpRequest();req_pi.open("GET",url_pi,true);req_pi.send(null);}else if(window.ActiveXObject){req_pi=new ActiveXObject("Microsoft.XMLHTTP");req_pi.open("GET",url_pi,true);req_pi.send();}
$('td1_home').style.behavior='url(#default#homepage)';$('td1_home').setHomePage('http://www.gennio.com');}
var gloaded=false;var end_gloaded=false;window.onload=function(){gloaded=true;}
var gen_pos=-1;var gen_mue=true;var inputBuscar="v_buscar";function gennes_dl_down(key)
{switch(key){case 27:$0("div_directlink");return false;break;case 38:if($v(inputBuscar)!=""&&$d("div_directlink")!="none")
gennes_dl_subir();return false;break;case 40:if($v(inputBuscar)!=""&&$d("div_directlink")!="none")
gennes_dl_bajar();return false;break;default:gen_mue=true;return false;}
return false;}
function gennes_dl_up(key,term)
{switch(key){case 27:return false;break;case 38:return false;break;case 40:return false;break;default:gennes_dl_inicia(term);}
return true;}
function gennes_dl_inicia(term)
{term=term.replace('\s+','');if(term.length==0||!basicmatch.test(term))
{$0("div_directlink");return false;}
term=ltrim(term);req_gennes_dl=createRequest();var n=($v("v_canalActual")=="web")?"1":"4";url_gennes_dl="gennio_directlink.php?v_buscar="+term+"&v_canCod="+n;sendRequest(url_gennes_dl,"req_gennes_dl");}
var gen_numpals;function handle_req_gennes_dl()
{var cr=completeRequest(req_gennes_dl);if(cr=="complete")
{var r=req_gennes_dl.responseText;req_gennes_dl=null;url_gennes_dl=null;if(r.indexOf("result_nada")==-1)
{gen_numpals=Number(get_innerHTML(r,"n"));var len=get_innerHTML(r,"l");if(gen_numpals!=0)
{for(var i=0;i<gen_numpals;i++)
{var pref,sufi;var pal=get_innerHTML(r,"w"+i);if(pal.length>55)
{pref=pal.substr(0,51)+"...";sufi=pal.substr(51);pal=pref+"<span class=\"dl2\">"+sufi+"</span>";}
pref=pal.substr(0,len);sufi=pal.substring(len);$("dlg_Pal"+i).innerHTML="<b class=\"dl\">"+pref+"</b>"+sufi;$1("dlg_Pal"+i);}
if(i<10)
for(;i<10;i++)
$0("dlg_Pal"+i);gen_pos=-1;gennes_dl_actualizapos("primero");if(gen_mue==true)$1("div_directlink");}}
else
$0("div_directlink");}
else if(cr=="error")
{req_gennes_dl=createRequest();sendRequest(url_gennes_dl,"req_gennes_dl");}}
function gennes_dl_subir()
{if(gen_pos>0)
{gen_pos--;gennes_dl_actualizapos("sube");var pal=$("dlg_Pal"+gen_pos).innerHTML;pal=dl_limpia(pal);$(inputBuscar).value=pal;}}
function gennes_dl_bajar()
{if(gen_pos<gen_numpals-1)
{gen_pos++;gennes_dl_actualizapos("baja");var pal=$("dlg_Pal"+gen_pos).innerHTML;pal=dl_limpia(pal);$(inputBuscar).value=pal;}}
function gennes_dl_actualizapos(subeobaja,num)
{if(subeobaja=='baja')
{if(gen_pos>0)
$("dlg_Pal"+(gen_pos-1)).style.background='#FFFFFF';$("dlg_Pal"+gen_pos).style.background='#D9E7F0';}
else if(subeobaja=='sube')
{$("dlg_Pal"+(gen_pos+1)).style.background='#FFFFFF';$("dlg_Pal"+gen_pos).style.background='#D9E7F0';}
else if(subeobaja=='mouse_over')
{if(gen_pos>0)
$("dlg_Pal"+gen_pos).style.background='#FFFFFF';gen_pos=-1;}
else
{for(var i=0;i<10;i++)
$("dlg_Pal"+i).style.background='#FFFFFF';}}
function dlg_click(pal)
{pal=dl_limpia(pal);$(inputBuscar).value=pal;$0("div_directlink");$("form"+$v("v_canalActual")).submit();}
function verLogin()
{$("div_login").style.left="";$("div_login").style.right="4px";$("div_login").style.top=($("divPubli"))?"75px":"55px";showLogin();}
function tag_ses(id)
{$("div_login").style.left=($(id).offsetLeft+75)+"px";$("div_login").style.top=($(id).offsetTop-49)+"px";showLogin();}
function recom_ses(id)
{$("div_login").style.left=(document.body.clientWidth/2-300/2)+"px";$("div_login").style.top=($(id).offsetTop-29)+"px";showLogin();}
function web_ses(id)
{$("div_login").style.left=($(id).offsetLeft+137)+"px";$("div_login").style.top=($(id).offsetTop+130)+"px";showLogin();}
function misgennes_ses()
{$("div_login").style.left=(document.body.clientWidth/2-300/2)+"px";$("div_login").style.top="72px";showLogin();}
function req_ses(id)
{var x,y;if(id=="pie_netvibes"){x=-25;y=-185;}
$("div_login").style.left=($(id).offsetLeft+x)+"px";$("div_login").style.top=($(id).offsetTop+y)+"px";showLogin();}
function showLogin()
{$1("div_login");if($("div_login").style.visibility=="hidden")
fader_login.toggle();else
$("v_usuName").focus();}
function cerrarLogin()
{$("formlogin").reset();fader_login.toggle();$("loginErr").innerHTML="";}
function doLogin()
{req_doLogin=createRequest();url_doLogin="ingreso/ingreso_validar.php?v_usuName="+$v("v_usuName")+"&v_usuPwd="+$v("v_usuPwd")+"&v_saveSesion="+(($("check_rec").checked==true)?"S":"");sendRequest(url_doLogin,"req_doLogin");$("btnLogin").disabled=true;}
function handle_req_doLogin()
{var cr=completeRequest(req_doLogin);if(cr=="complete")
{var r=req_doLogin.responseText;req_doLogin=null;url_doLogin=null;$("btnLogin").disabled=false;if(r.indexOf("err_log_msg")==-1)
window.location.reload();else
{$("loginErr").innerHTML=r;$("v_usuPwd").value="";$("v_usuName").focus();$("v_usuName").select();}}
else if(cr=="error")
{req_doLogin=createRequest();sendRequest(url_doLogin,"req_doLogin");}}
function registrar()
{req_registrar=createRequest();var t=$v("v_reg_usuIntereses");t=($v("browser")=="FIREFOX")?t.replace(/\n/gi,''):t.replace(/\r\n/gi,'');url_registrar="registro/registro_sql.php"+"?v_usuName="+$v("v_reg_usuName")+"&v_usuPwd="+$v("v_reg_usuPwd")+"&v_usuPwd2="+$v("v_reg_usuPwd2")+"&v_usuEmail="+$v("v_reg_usuMail")+"&v_usuInfo="+$v("check_info")+"&v_usuCodSeg="+$v("v_reg_usuCaptcha")+"&v_usuIntereses="+t;sendRequest(url_registrar,"req_registrar");$("regErr").innerHTML="&nbsp;";$0("verif_alert");$("btnRegistro").disabled=true;}
function handle_req_registrar()
{var cr=completeRequest(req_registrar);if(cr=="complete")
{var r=req_registrar.responseText;req_registrar=null;url_registrar=null;$("btnRegistro").disabled=false;if(r.indexOf("err_reg_")==-1)
{if(r.indexOf("redir_usu_tool")!=-1)
location.href="/registro/registro_confirmado_toolbar.php?v_usuUrl="+get_innerHTML(r,"redir_usu_tool");else
{$("reg_msg_txt").innerHTML=r;fader_div_reg_form.toggle();$1('div_reg_msg');fader_div_reg_msg.toggle();$("v_buscar").focus();if(r.indexOf("Te hemos")!=-1)
setTimeout("location.href='/'",5000);}}
else
{$("regErr").innerHTML=r;$1("verif_alert");if(r.indexOf("err_reg_usu")!=-1)
{$("v_reg_usuName").focus();$("v_reg_usuName").select();}
else if(r.indexOf("err_reg_email")!=-1)
{$("v_reg_usuMail").focus();$("v_reg_usuMail").select();}
else if(r.indexOf("err_reg_intereses")!=-1)
{$("v_reg_usuIntereses").focus();$("v_reg_usuIntereses").select();}
else if(r.indexOf("err_reg_clave1")!=-1)
{$("v_reg_usuPwd").value="";$("v_reg_usuPwd2").value="";$("v_reg_usuPwd").focus();}
else if(r.indexOf("err_reg_clave2")!=-1)
{$("v_reg_usuPwd2").focus();}
else if(r.indexOf("err_reg_captcha")!=-1)
{$("v_reg_usuCaptcha").value="";$("v_reg_usuCaptcha").focus();}
var timestamp=new Date();$("imgCaptcha").src="registro/visual-captcha.php?timestamp="+timestamp.getTime();$("v_reg_usuCaptcha").value="";}}
else if(cr=="error")
{req_registrar=createRequest();sendRequest(url_registrar,"req_registrar");}}
function verif_name2(v)
{if($("regErr").innerHTML.indexOf("err_reg_email")!==-1)return false;if(trim(v)==""){$("regErr").innerHTML="&nbsp;";$0("verif_alert");$0("verif_name_ok");return false;}
if(v.length<3){$("regErr").innerHTML="&nbsp;";$0("verif_alert");$0("verif_name_ok");return false;}
req_verif_name2=createRequest();url_verif_name2="registro/registro_verif.php?input=name"+"&value="+v;sendRequest(url_verif_name2,"req_verif_name2");$("regErr").innerHTML="&nbsp;";$0("verif_alert");$("span_verif_name").style.visibility="visible";$0("verif_name_ok");}
function handle_req_verif_name2()
{var cr=completeRequest(req_verif_name2);if(cr=="complete")
{var r=req_verif_name2.responseText;req_verif_name2=null;url_verif_name2=null;$("span_verif_name").style.visibility="hidden";if(r.indexOf("err_reg_")==-1)
{$1("verif_name_ok");}
else
{$("regErr").innerHTML=r;$1("verif_alert");}}
else if(cr=="error")
{req_verif_name2=createRequest();sendRequest(url_verif_name2,"req_verif_name2");}}
function verif_name(v)
{if($("regErr").innerHTML.indexOf("err_reg_email")!==-1)return false;if(trim(v)==""){$("regErr").innerHTML="&nbsp;";$0("verif_alert");$0("verif_name_ok");return false;}
req_verif_name=createRequest();url_verif_name="registro/registro_verif.php?input=name"+"&value="+v;sendRequest(url_verif_name,"req_verif_name");$("regErr").innerHTML="&nbsp;";$0("verif_alert");$("span_verif_name").style.visibility="visible";$0("verif_name_ok");$("v_reg_usuName").disabled=true;}
function handle_req_verif_name()
{var cr=completeRequest(req_verif_name);if(cr=="complete")
{var r=req_verif_name.responseText;req_verif_name=null;url_verif_name=null;$("v_reg_usuName").disabled=false;$("span_verif_name").style.visibility="hidden";if(r.indexOf("err_reg_")==-1)
{$1("verif_name_ok");}
else
{$("regErr").innerHTML=r;$1("verif_alert");$("v_reg_usuName").focus();$("v_reg_usuName").select();}}
else if(cr=="error")
{req_verif_name=createRequest();sendRequest(url_verif_name,"req_verif_name");}}
function verif_mail(v)
{if($("regErr").innerHTML.indexOf("err_reg_usu")!==-1)return false;if(trim(v)==""){$("regErr").innerHTML="&nbsp;";$0("verif_alert");$0("verif_mail_ok");return false;}
req_verif_mail=createRequest();url_verif_mail="registro/registro_verif.php?input=mail"+"&value="+v;sendRequest(url_verif_mail,"req_verif_mail");$("regErr").innerHTML="&nbsp;";$0("verif_alert");$("span_verif_mail").style.visibility="visible";$0("verif_mail_ok");$("v_reg_usuMail").disabled=true;}
function handle_req_verif_mail()
{var cr=completeRequest(req_verif_mail);if(cr=="complete")
{var r=req_verif_mail.responseText;req_verif_mail=null;url_verif_mail=null;$("v_reg_usuMail").disabled=false;$("span_verif_mail").style.visibility="hidden";if(r.indexOf("err_reg_")==-1)
{$1("verif_mail_ok");}
else
{$("regErr").innerHTML=r;$1("verif_alert");$("v_reg_usuMail").focus();$("v_reg_usuMail").select();}}
else if(cr=="error")
{req_verif_mail=createRequest();sendRequest(url_verif_mail,"req_verif_mail");}}
function intereses_contar()
{var limitNum=250;if($("v_reg_usuIntereses").value.length>250)
{$("v_reg_usuIntereses").value=$("v_reg_usuIntereses").value.substring(0,limitNum);}}
function recuperar()
{req_recuperar=createRequest();url_recuperar="ingreso/recuperar_sql.php?v_mail="+$v("v_rec_usuMail");sendRequest(url_recuperar,"req_recuperar");$("btnRecuperar").disabled=true;}
function handle_req_recuperar()
{var cr=completeRequest(req_recuperar);if(cr=="complete")
{var r=req_recuperar.responseText;req_recuperar=null;url_recuperar=null;$("btnRecuperar").disabled=false;if(r.indexOf("err_rec")==-1)
{$("rec_msg_txt").innerHTML=r;fader_div_rec_form.toggle();$1('div_recuperar_msg');fader_div_rec_msg.toggle();$("v_buscar").focus();}
else
{$("recuperarErr").innerHTML=r;$("v_rec_usuMail").focus();$("v_rec_usuMail").select();}}
else if(cr=="error")
{req_recuperar=createRequest();sendRequest(url_recuperar,"req_recuperar");}}
var cCan,cNum;function copiar(v_resCod,v_pclNombre1,v_numFrame,v_canal,v_tipo,v_opcion,v_enlCod,FLOOR,ID,v_favCod)
{$("v_c").value=v_canal;$("v_n").value=v_numFrame;cCan=v_canal;cNum=v_numFrame;var url="mibusca/enlace_sql.php?v_resCod="+v_resCod+"&v_pclNombre1="+v_pclNombre1+"&v_numFrame="+v_numFrame+"&v_canal="+v_canal+"&v_tipo="+v_tipo+"&v_opcion="+v_opcion+"&v_enlCod="+v_enlCod+"&FLOOR="+FLOOR+"&ID="+ID+"&v_codFav="+v_favCod;req_copyAjax=createRequest();url_copyAjax=url;sendRequest(url_copyAjax,"req_copyAjax");}
function handle_req_copyAjax()
{var cr=completeRequest(req_copyAjax);if(cr=="complete")
{var r=req_copyAjax.responseText;req_copyAjax=null;url_copyAjax=null;var cod=_parse(r,"cod");var ptje=_parse(r,"ptje");var nom=_parse(r,"nom");var url=_parse(r,"url");var res=_parse(r,"res");var ngen=Number(_parse(r,"ngen"));var gennes=new Array(ngen);for(var i=1;i<=ngen;i++)
gennes[i]=_parse(r,"gen"+i);var tgtit=_parse(r,"tgtit");var val=_parse(r,"val");var obs=_parse(r,"obs");var fav=_parse(r,"fav");var nults=Number(_parse(r,"nnew"));var ultags=new Array(nults);for(i=1;i<=nults;i++)
ultags[i]=_parse(r,"new"+i);if(nults>0)$1("g_spanUlt");var dom=_parse(r,"dom");if(dom=="1")$1("ec_img_rank");else $0("ec_img_rank");if(cCan=="g")
{if($("gPG1"+cNum))
$("gPG1"+cNum).innerHTML=ptje;else
$("gPX1"+cNum).innerHTML=ptje+"<br>";$("gEnl"+cNum).value=cod;}
else
{$("wPG1"+cNum).innerHTML=ptje+"<br>";$("wPG2"+cNum).innerHTML="Gennes"+"<br><br>";$("wPX1"+cNum).innerHTML="";$("wPX2"+cNum).innerHTML="";$("wEnl"+cNum).value=cod;}
llena_form(cNum,cod,ptje,nom,url,res,ngen,gennes,val,obs,fav,"pub",tgtit,nults,ultags);muestra_form(cNum,cCan);$0(cCan+"CG1"+cNum);$1(cCan+"EG1"+cNum);if(cCan=="g")
$1(cCan+"EG1"+cNum);else
{if(cCan=="w")
$1(cCan+"EG1"+cNum);else if(cCan=="m")
$1(cCan+"EG1"+cNum);}}
else if(cr=="error")
{req_copyAjax=createRequest();sendRequest(url_copyAjax,"req_copyAjax");}}
var eNum,eCan;function editar(v_numFrame,v_enlCod,v_canal,v_favCod)
{$("v_c").value=v_canal;$("v_n").value=v_numFrame;eNum=v_numFrame;eCan=v_canal;v_enlCod=$v(v_canal+"Enl"+v_numFrame);var url="mibusca/enlace_valores.php?v_enlCod="+v_enlCod+"&v_codFav="+v_favCod;req_editAjax=createRequest();url_editAjax=url;sendRequest(url_editAjax,"req_editAjax");if(eCan!="w")
{$(eCan+"EG1"+eNum).className="g3";$(eCan+"EG1"+eNum).innerHTML=(eCan=="w"&&$("wCG1"+eNum)!=null)?"<br><br>Espere...":"Espere...";}
else
{$0(eCan+"EG1"+eNum);$1(eCan+"CG1"+eNum);$(eCan+"CG1"+eNum).className="g3";$(eCan+"CG1"+eNum).innerHTML=(eCan=="w"&&$("wCG1"+eNum)!=null)?"Espere...":"Espere...";}}
function handle_req_editAjax()
{var cr=completeRequest(req_editAjax);if(cr=="complete")
{var r=req_editAjax.responseText;req_editAjax=null;url_editAjax=null;if(eCan=="m")
{$0("mp"+eNum);$0("mb"+eNum);}
var cod=_parse(r,"cod");var ptje=_parse(r,"ptje");var nom=_parse(r,"nom");var url=_parse(r,"url");var res=_parse(r,"res");var ngen=Number(_parse(r,"ngen"));var gennes=new Array(ngen);for(var i=1;i<=ngen;i++)
gennes[i]=_parse(r,"gen"+i);var tgtit=_parse(r,"tgtit");var val=_parse(r,"val");var obs=_parse(r,"obs");var fav=_parse(r,"fav");var pubpriv=_parse(r,"pubpriv");var nults=Number(_parse(r,"nnew"));var ultags=new Array(nults);for(i=1;i<=nults;i++)
ultags[i]=_parse(r,"new"+i);if(nults>0)$1("g_spanUlt");var dom=_parse(r,"dom");if(dom=="1")$1("ec_img_rank");else $0("ec_img_rank");$($v("v_c")+"Enl"+$v("v_n")).value=cod;llena_form(eNum,cod,ptje,nom,url,res,ngen,gennes,val,obs,fav,pubpriv,tgtit,nults,ultags);muestra_form(eNum,eCan);if(eCan=="g")
$(eCan+"EG1"+eNum).innerHTML=((eCan=="w"||eCan=="g")&&$("wCG1"+eNum)!=null)?'<img hspace="0" src="favoritos/images/editar.gif" border="0">':'<img hspace="0" src="favoritos/images/editar.gif" border="0">';else
{if(eCan=="w")
{$0(eCan+"CG1"+eNum);$1(eCan+"EG1"+eNum);}
else
$(eCan+"EG1"+eNum).innerHTML=($("wCG1"+eNum)!=null)?'Editar':'Editar';}
if(eCan=="m")
{$1("mp"+eNum);$1("mb"+eNum);}}
else if(cr=="error")
{req_editAjax=createRequest();sendRequest(url_editAjax,"req_editAjax");}}
function enviar_php()
{$("de_guardar").disabled=true;var t=document.formenlace.v_pclNombre1.value;t=($v("browser")=="FIREFOX")?t.replace(/\n/gi,''):t.replace(/\r\n/gi,'');var cod_h=$v($v("v_c")+"Enl"+$v("v_n"));var url="mibusca/enlace_sql.php?v_enlCod="+cod_h+"&v_canal="+$v("v_c")+"&v_enlNombre="+document.formenlace.v_enlNombre.value+"&v_enlResumen="+document.formenlace.v_enlResumen.value+"&v_enlValoracion="+getValoracion()+"&v_pclNombre1="+t+"&v_enlObserva="+document.formenlace.v_enlObserva.value+"&v_enlPubPriv="+document.formenlace.v_enlPubPriv.value+"&v_tagTitulo="+document.formenlace.v_tagTitulo.value+"&v_opcion=save";req_saveAjax=createRequest();url_saveAjax=url;sendRequest(url_saveAjax,"req_saveAjax");$("msg_guardando").innerHTML="<span style='font-family: Verdana, Arial, Helvetica, sans-serif;font-size: 10px;'>Guardando...</span>";}
function handle_req_saveAjax()
{var cr=completeRequest(req_saveAjax);if(cr=="complete")
{var r=req_saveAjax.responseText;req_saveAjax=null;url_saveAjax=null;var c=$v("v_c");var n=$v("v_n");var pubpriv=_parse(r,"pubpriv");var flagvacio=_parse(r,"vacio");var ptje=_parse(r,"ptje");var nults=Number(_parse(r,"nnew"));var ultags=new Array(nults);for(var i=1;i<=nults;i++)
ultags[i]=_parse(r,"new"+i);var utags="";for(i=1;i<=nults;i++)
utags=utags+(ultags[i]+", ");utags=utags.substr(0,(utags.length)-2);$("g_ec_ultimos").value=utags;if(c=="m")
{$("cel"+n).className=(pubpriv=="priv")?"mc":"ma";if(pubpriv=="priv")
{$0('gen_pub_'+n);$1('gen_pri_'+n);}
else
{$1('gen_pub_'+n);$0('gen_pri_'+n);}}
if(flagvacio=="0")
{if(c=="w")
$("wPG1"+n).innerHTML=ptje+"<br>";else if((c=="g")||(c=="m"))
$("gPG1"+n).innerHTML=ptje;}
$("msg_guardando").innerHTML="";$("de_guardar").disabled=false;editar_cerrar();}
else if(cr=="error")
{req_saveAjax=createRequest();sendRequest(url_saveAjax,"req_saveAjax");}}
var dNum;function borrar(v_numFrame,v_codEnl,num)
{dNum=v_numFrame;var url="favoritos/favoritos_borra_ajax.php?v_codEnl="+v_codEnl;req_delAjax=createRequest();url_delAjax=url;sendRequest(url_delAjax,"req_delAjax");$("mb"+dNum).innerHTML="Borrando...";}
function handle_req_delAjax()
{var cr=completeRequest(req_delAjax);if(cr=="complete")
{var r=req_delAjax.responseText;req_delAjax=null;url_delAjax=null;$0("mp"+dNum);$0("mEG1"+dNum);$("mb"+dNum).innerHTML="Borrar";$1("mp"+dNum);$1("mEG1"+dNum);setTimeout("$('fila'+dNum).style.display='none'",10);}
else if(cr=="error")
{req_delAjax=createRequest();sendRequest(url_delAjax,"req_delAjax");}}
function llena_form(num,cod,ptje,nom,url,res,ngen,gennes,val,obs,fav,pubpriv,tgtit,nults,ultags)
{document.formenlace.v_enlCod.value=cod;document.formenlace.v_favCod.value=fav;document.formenlace.v_enlNombre.value=nom;document.formenlace.v_enlUrl.value=url;var url_mostrar=(url.length>38)?url.substring(0,35)+"...":url;$("td_url").innerHTML=url_mostrar;document.formenlace.v_enlResumen.value=res;var tags="";for(var i=1;i<=ngen;i++)
tags=tags+(gennes[i]+", ");tags=tags.substr(0,(tags.length)-2);document.formenlace.v_pclNombre1.value=tags;var utags="";for(i=1;i<=nults;i++)
{if(tags.indexOf(ultags[i])==-1)
utags=utags+(ultags[i]+", ");}
if(utags!="")
{utags=utags.substr(0,(utags.length)-2);$("g_ec_ultimos").value=utags;}
else
$0("g_spanUlt");document.formenlace.v_tagTitulo.value=tgtit;enlace_valoracion(val);document.formenlace.v_enlObserva.value=obs;alte_pubpriv(pubpriv);}
var gec_scroll_thread;function muestra_form(v_numFrame,c)
{gec_scroll_thread=setInterval("gec_scroll()",100);setTimeout("gmuestra_divs()",90);}
function gmuestra_divs()
{$1("div_enlace_out");$1("som_enlace");if($("div_enlace_out").style.visibility=="hidden")
{ec_enlace_fader.toggle();ec_som_fader.toggle();}}
function gec_scroll()
{var x=document.body.clientWidth/2-532/2+46;var y=document.body.scrollTop+top.document.body.clientHeight/2-315/2;$("div_enlace_out").style.left=x
$("div_enlace_out").style.top=y;$("som_enlace").style.left=x
$("som_enlace").style.top=y;$("gdiv_tiras").style.left=x-46;$("gdiv_tiras").style.top=y;}
function editar_cerrar()
{clearInterval(gec_scroll_thread);$0("gdiv_tiras");$0("ec_img_rank");g_cerrarv();ec_enlace_fader.toggle();ec_som_fader.toggle();}
function enviar()
{if(de_validaDatos()!=false)
enviar_php();}
function de_validaDatos(){if(trim(document.formenlace.v_enlNombre.value)==""){de_muestraFranja("Ingresa Nombre");document.formenlace.v_enlNombre.focus();return false;}
var t=document.formenlace.v_pclNombre1.value;t=($v("browser")=="FIREFOX")?t.replace(/\n/gi,''):t.replace(/\r\n/gi,'');if(trim(t)==""){de_muestraFranja("Ingresa por lo menos un Tag");document.formenlace.v_pclNombre1.focus();return false;}}
function de_muestraFranja(msg)
{$("td_err_ed").innerHTML=msg;$("td_err_ed").className="error";}
function getValoracion()
{var v;if($("rbueno").checked==true)v="3";else if($("rmuybueno").checked==true)v="2";else if($("rexcelente").checked==true)v="1";return v;}
function enlace_valoracion(o)
{if(o=="1")$("rexcelente").checked=true;else if(o=="2")$("rmuybueno").checked=true;else if(o=="3")$("rbueno").checked=true;}
function pub_priv()
{if(document.formenlace.v_enlPubPriv.value=="pub")
{$0("img_pub");$1("img_priv");$("msg_pub_priv").innerHTML="Enlace Privado";document.formenlace.v_enlPubPriv.value="priv";}
else if(document.formenlace.v_enlPubPriv.value=="priv")
{$0("img_priv");$1("img_pub");$("msg_pub_priv").innerHTML="Enlace Público";document.formenlace.v_enlPubPriv.value="pub";}}
function alte_pubpriv(pubpriv)
{if(pubpriv=="priv")
{$0("img_pub");$1("img_priv");$("msg_pub_priv").innerHTML="Enlace Privado";document.formenlace.v_enlPubPriv.value="priv";}
else if(pubpriv=="pub")
{$0("img_priv");$1("img_pub");$("msg_pub_priv").innerHTML="Enlace Público";document.formenlace.v_enlPubPriv.value="pub";}}
function benlace_click(o)
{if($v('enlace_opcionactual')!=o)
{var oa=$v("enlace_opcionactual");$("enlace_opcionactual").value=o;$("td_"+o).className="ec_opc1";$("td_"+oa).className="ec_opc2";$0("div_"+oa);$1("div_"+o);}}
var g_threadv;function g_slideTags(o)
{g_vClick(o);g_threadv=setInterval("g_izqv()",100);}
function g_vClick(o)
{if($v("gopc_vtags")=="ninguna")
{$("gtd_"+o).className="ec_opc1";$("gopc_vtags").value=o;g_vload(o,1);}
else
{if($v("gopc_vtags")!=o)
{var oa=$v("gopc_vtags");$("gopc_vtags").value=o;$("gtd_"+o).className="ec_opc1";$("gtd_"+oa).className="ec_opc2";g_vload(o,1);}}}
function g_vload(o,p)
{req_g_vload=createRequest();url_g_vload="gennioget.php?v_php=gennes_tags_ventana.php&v_opc="+o+"&v_pag="+p+"&v_favCod="+document.formenlace.v_favCod.value;sendRequest(url_g_vload,"req_g_vload");$0("gv_content");$1("gv_loader");}
function handle_req_g_vload()
{var cr=completeRequest(req_g_vload);if(cr=="complete")
{var r=req_g_vload.responseText;req_g_vload=null;url_g_vload=null;$("gv_content").innerHTML=r;$0("gv_loader");$1("gv_content");}
else if(cr=="error")
{req_g_vload=createRequest();sendRequest(url_g_vload,"req_g_vload");}}
var g_offv=0;function g_izqv()
{if(g_offv<=-(218-46))
{clearInterval(g_threadv);$("gf_vtags").value=1;}
else
{g_offv=$("gdiv_vtags").style.left;g_offv=Number(g_offv.replace(/px/gi,""));g_offv+=-44;$("gdiv_vtags").style.left=g_offv+"px";}}
function g_cerrarv()
{if($v("gf_vtags")==1)
g_threadv=setInterval("g_derv()",100);}
function g_derv()
{if(g_offv>=48)
{clearInterval(g_threadv);$("gf_vtags").value=0;$("gopc_vtags").value="ninguna";$("gtd_mist").className="ec_opc2";$("gtd_tust").className="ec_opc2";}
else
{g_offv=$("gdiv_vtags").style.left;g_offv=Number(g_offv.replace(/px/gi,""));g_offv+=44;$("gdiv_vtags").style.left=g_offv+"px";}}
function gv_add(p)
{var t=$v("v_pclNombre1");t=trim(t);if(t=="")
$("v_pclNombre1").value=p;else
{if(t.lastIndexOf(",")+1==t.length)
$("v_pclNombre1").value=t+(" "+p);else
$("v_pclNombre1").value=t+(", "+p);}}
function g_ecAgregaUlt()
{$("v_pclNombre1").value+=(", "+$v("g_ec_ultimos"));}
var gec_scroll_thread=null;function gec_ranking()
{gec_scroll_thread=setInterval("gec_rank_scroll()",100);setTimeout("gec_rank_muestra_divs()",90);$("rank_voffset").style.height="10px";gennRank1(document.formenlace.v_favCod.value);$1("rank_out");if($v("browser")!="MSIE"){if($("rank_out").style.visibility=="hidden"){fader_bubble.toggle();}}}
function gec_rank_muestra_divs()
{$0("rank_bubble_arriba");$1("rank_bubble");}
function gec_rank_scroll()
{var x=document.body.clientWidth/2-532/2+46-30;var y=document.body.scrollTop+top.document.body.clientHeight/2-315/2-90;$("rank_out").style.left=x;$("rank_out").style.top=y;}
function visita(v_numFrame,v_canal,v_favCod)
{ee_v_numFrame=v_numFrame;ee_v_canal=v_canal;req_visita=createRequest();url_visita="mibusca/visitas_sql.php&v_codFav="+v_favCod;sendRequest(url_visita,"req_visita");}
function handle_req_visita()
{var cr=completeRequest(req_visita);if(cr=="complete")
{req_visita=null;url_visita=null;}
else if(cr=="error")
{req_visita=createRequest();sendRequest(url_visita,"req_visita");}}
function ranking(c,id,g)
{$(id).style.position="relative";var offsetLeft_normal=123-90+15;var offsetTop_normal=-18-250;var offsetLeft_arriba=123-90+15;var offsetTop_arriba=-18-250+330;if(id=="fila0")
{$("rank_out").style.left=$(id).offsetLeft+offsetLeft_arriba;$("rank_out").style.top=$(id).offsetTop+offsetTop_arriba;$0("rank_bubble");$1("rank_bubble_arriba");$("rank_voffset").style.height="45px";}
else
{$("rank_out").style.left=$(id).offsetLeft+offsetLeft_normal;$("rank_out").style.top=$(id).offsetTop+offsetTop_normal;$0("rank_bubble_arriba");$1("rank_bubble");$("rank_voffset").style.height="10px";}
gennRank1(c);$1("rank_out");if($v("browser")!="MSIE")
{if($("rank_out").style.visibility=="hidden")
fader_bubble.toggle();}}
function ranking_cerrar()
{if($v("browser")!="MSIE")
{if($("rank_out").style.visibility!="hidden")
fader_bubble.toggle();}
else
{$0("rank_out");}
if(gec_scroll_thread!=null)clearInterval(gec_scroll_thread);}
var gennRank1_c;function gennRank1(c)
{gennRank1_c=c;req_gennRank1=createRequest();url_gennRank1="gennes_ranking.php?v_CodFav="+c+"&v_buscar="+$v("v_buscar")+"&v_parte=1";sendRequest(url_gennRank1,"req_gennRank1");$("txtRank").innerHTML="<table border=0 cellpadding=2 cellspacing=3 align='center'><tr><td align='center'><br><br><br><br><br><span><img src='images/loading.gif' width='32'></span></td></tr></table>";}
function handle_req_gennRank1()
{var cr=completeRequest(req_gennRank1);if(cr=="complete")
{var r=req_gennRank1.responseText;req_gennRank1=null;url_gennRank1=null;$("txtRank").innerHTML=r;gennRank2(gennRank1_c);}
else if(cr=="error")
{req_gennRank1=createRequest();sendRequest(url_gennRank1,"req_gennRank1");}}
function gennRank2(c)
{req_gennRank2=createRequest();url_gennRank2="gennes_ranking.php?v_CodFav="+c+"&v_buscar="+$v("v_buscar")+"&v_parte=2";sendRequest(url_gennRank2,"req_gennRank2");}
function handle_req_gennRank2()
{var cr=completeRequest(req_gennRank2);if(cr=="complete")
{var r=req_gennRank2.responseText;req_gennRank2=null;url_gennRank2=null;$("txtRank").innerHTML=r;gennRank3(gennRank1_c);}
else if(cr=="error")
{req_gennRank2=createRequest();sendRequest(url_gennRank2,"req_gennRank2");}}
function gennRank3(c)
{req_gennRank3=createRequest();url_gennRank3="gennes_ranking.php?v_CodFav="+c+"&v_buscar="+$v("v_buscar")+"&v_parte=3";sendRequest(url_gennRank3,"req_gennRank3");}
function handle_req_gennRank3()
{var cr=completeRequest(req_gennRank3);if(cr=="complete")
{var r=req_gennRank3.responseText;req_gennRank3=null;url_gennRank3=null;$("txtRank").innerHTML=r;}
else if(cr=="error")
{req_gennRank3=createRequest();sendRequest(url_gennRank3,"req_gennRank3");}}
function gennCompara(c)
{if($v("txtRankCompara")=="")
{muestraFranjaRanking('Debes ingresar las direcciones que quieres comparar');return true;}
req_gennCompara=createRequest();url_gennCompara="gennes_ranking_compara.php?v_CodFav="+c+"&v_Urls="+$v("txtRankCompara");sendRequest(url_gennCompara,"req_gennCompara");$("btnRankCompara").value="Espere...";$("btnRankCompara").disabled=true;$1("spanRuedaGenn");}
function handle_req_gennCompara()
{var cr=completeRequest(req_gennCompara);if(cr=="complete")
{var r=req_gennCompara.responseText;req_gennCompara=null;url_gennCompara=null;$0("spanRuedaGenn");$("txtRank").innerHTML=r;}
else if(cr=="error")
{req_gennCompara=createRequest();sendRequest(url_gennCompara,"req_gennCompara");}}
function muestraFranjaRanking(msg)
{$("franja_gennrank_error").style.background="#e10033";$("franja_gennrank_msg_error").innerHTML="<span style='font-size:10px;font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#ffffff' ><b>"+msg+"</b></font></span>";$1("franja_gennrank_error");}
function validar(e,fav)
{var tecla=(document.all)?e.keyCode:e.which;if(tecla==13)
gennCompara(fav);}
var spCod;function esSpam(codFav,pabBus,codorden,canal)
{spCod=codorden;req_esSpam=createRequest();url_esSpam="favoritos/favorito_span_ajax.php?v_codFav="+codFav+"&v_buscar="+pabBus+"&v_canal="+canal;sendRequest(url_esSpam,"req_esSpam");$1("gen_proc_"+codorden);$0("gen_sp_"+codorden);}
function handle_req_esSpam()
{var cr=completeRequest(req_esSpam);if(cr=="complete")
{var r=req_esSpam.responseText;req_esSpam=null;url_esSpam=null;$0("gen_proc_"+spCod);$1("gen_gra_"+spCod);setTimeout("$0('gen_gra_"+spCod+"');",3000);}
else if(cr=="error")
{req_esSpam=createRequest();sendRequest(url_esSpam,"req_esSpam");}}
var PrPu_pp,PrPu_fila;function setPrivPub(codFav,priv_pub,codEnl,fila)
{PrPu_pp=priv_pub;PrPu_fila=fila;if(priv_pub==1)
{$1("gen_pro_"+fila);$0("gen_pub_"+fila);}
if(priv_pub==2)
{$1("gen_pro_"+fila);$0("gen_pri_"+fila);}
req_setPrivPub=createRequest();url_setPrivPub="include/gennes_privado_ajax.php?v_codFav="+codFav+"&v_priFav="+priv_pub+"&v_codEnl="+codEnl;sendRequest(url_setPrivPub,"req_setPrivPub");}
function handle_req_setPrivPub()
{var cr=completeRequest(req_setPrivPub);if(cr=="complete")
{var r=req_setPrivPub.responseText;req_setPrivPub=null;url_setPrivPub=null;if(PrPu_pp==1)
{$1("gen_pri_"+PrPu_fila);$0("gen_pro_"+PrPu_fila);$('cel'+PrPu_fila).className="mc";}
if(PrPu_pp==2)
{$1("gen_pub_"+PrPu_fila);$0("gen_pro_"+PrPu_fila);$('cel'+PrPu_fila).className="ma";}}
else if(cr=="error")
{req_setPrivPub=createRequest();sendRequest(url_setPrivPub,"req_setPrivPub");}}
var navegador;if(navigator.userAgent.indexOf("MSIE")>=0)navegador=0;else navegador=1;var muNum,muX,muY;function mu(v_usuCod,v_genUrl,v_num)
{$0("div_mu");muNum=v_num;muCursor();req_mu=createRequest();url_mu="gennes_usuarios_enlace.php?v_usuCod="+v_usuCod+"&v_genUrl="+v_genUrl+"&v_num="+v_num+"&v_canal=g";sendRequest(url_mu,"req_mu");$("gMasUsuarios"+v_num).style.display="block";$("gMasUsuarios"+v_num).innerHTML="<table border=0 cellpadding=2 cellspacing=3 align='center'><tr><td class='celda_cargando'><b>Cargando ...</b></td></tr></table>";}
function handle_req_mu()
{var cr=completeRequest(req_mu);if(cr=="complete")
{var r=req_mu.responseText;req_mu=null;url_mu=null;$("gMasUsuarios"+muNum).innerHTML="";$("div_mu").innerHTML=r;$("div_mu").style.left=(muX-110)+"px";$("div_mu").style.top=(muY+8)+"px";$1("div_mu");}
else if(cr=="error")
{req_mu=createRequest();sendRequest(url_mu,"req_mu");}}
function muCursor()
{if(navegador==0)
document.attachEvent("onmousedown",muPos);if(navegador==1)
document.addEventListener("mouseup",muPos,true);}
function muPos(event)
{var pos=posMouse(event);muX=pos["x"];muY=pos["y"];if(navegador==0)
document.detachEvent("onmousedown",muPos);if(navegador==1)
document.removeEventListener("mouseup",muPos,true);}
var fadeout=false;var pAncho,pAlto;function iniPubli()
{if(end_gloaded==true)
{if(fadeout==false)
{$("divPubli").style.left=(document.body.clientWidth/2-pAncho/2)+"px";$("divPubli").style.top="20px";$1("divPubli");cuentaPubli3($v("franja_publiAnun"),$v("v_buscar"));fadeout=true;iniCursor();}}}
function endPubli()
{if(navegador==0)
document.detachEvent("onmousemove",checkCursor);if(navegador==1)
document.removeEventListener("mousemove",checkCursor,true);$0("divPubli");fadeout=false;}
function iniCursor()
{if(navegador==0)
document.attachEvent("onmousemove",checkCursor);if(navegador==1)
document.addEventListener("mousemove",checkCursor,true);}
var cursorIn=false;function checkCursor(event)
{var pos=posMouse(event);var publX=parseInt($("divPubli").style.left);var publY=parseInt($("divPubli").style.top);if(pos["x"]>=publX&&pos["x"]<=publX+pAncho&&pos["y"]>=publY&&pos["y"]<=publY+pAlto)
cursorIn=true;else
{if(cursorIn==true)
{cursorIn=false;endPubli();}}}
function posMouse(event)
{var pos=new Array();if(navegador==0)
{pos["x"]=window.event.clientX+document.body.clientLeft+document.body.scrollLeft;pos["y"]=window.event.clientY+document.body.clientTop+document.body.scrollTop;}
if(navegador==1)
{pos["x"]=event.clientX+window.pageXOffset;pos["y"]=event.clientY+window.pageYOffset;}
return pos;}
function cuentaPubli2(a,t)
{req_cuentaPubli2=createRequest();url_cuentaPubli2="gennio_publi2.php?v_publiAnun="+a+"&v_publiTag="+t+"&v_canal="+$v("v_canalActual");sendRequest(url_cuentaPubli2,"req_cuentaPubli2");}
function handle_req_cuentaPubli2()
{var cr=completeRequest(req_cuentaPubli2);if(cr=="complete")
{var r=req_cuentaPubli2.responseText;req_cuentaPubli2=null;url_cuentaPubli2=null;}
else if(cr=="error")
{req_cuentaPubli2=createRequest();sendRequest(url_cuentaPubli2,"req_cuentaPubli2");}}
function cuentaPubli3(a,t)
{req_cuentaPubli3=createRequest();url_cuentaPubli3="gennio_publi3.php?v_publiAnun="+a+"&v_publiTag="+t+"&v_canal="+$v("v_canalActual");sendRequest(url_cuentaPubli3,"req_cuentaPubli3");}
function handle_req_cuentaPubli3()
{var cr=completeRequest(req_cuentaPubli3);if(cr=="complete")
{var r=req_cuentaPubli3.responseText;req_cuentaPubli3=null;url_cuentaPubli3=null;}
else if(cr=="error")
{req_cuentaPubli3=createRequest();sendRequest(url_cuentaPubli3,"req_cuentaPubli3");}}
function tagRel(b)
{req_tagRel=createRequest();url_tagRel="gennes_palabras.php?v_buscar="+b;sendRequest(url_tagRel,"req_tagRel");}
function handle_req_tagRel()
{var cr=completeRequest(req_tagRel);if(cr=="complete")
{var r=req_tagRel.responseText;req_tagRel=null;url_tagRel=null;$("span_relacionados").innerHTML=r;}
else if(cr=="error")
{req_tagRel=createRequest();sendRequest(url_tagRel,"req_tagRel");}}
var MyTool=null;function ToolBarInit(tool)
{if(readCookie("c_usuToolv2")==null)
{if(readCookie("c_usuToolv2_ff")==null)
{createCookie("c_usuToolv2","usuToolv2_recuperado",365);window.location.reload();}
else if(readCookie("c_usuToolv2_ff")=="usuToolv2_ff_uninstall")
{createCookie("c_usuToolv2","",-1);createCookie("c_usuToolv2_ff_install","",-1);createCookie("c_usuToolv2_ff","",-1);window.location.reload();}}
MyTool=tool;MyTool.Reload();}
function guardaPal(b,c,p)
{req_guardaPal=createRequest();url_guardaPal="gennio_almacenapalabra.php?v_buscar="+b+"&v_canCod="+c+"&v_php="+p;sendRequest(url_guardaPal,"req_guardaPal");}
function handle_req_guardaPal()
{var cr=completeRequest(req_guardaPal);if(cr=="complete")
{req_guardaPal=null;url_guardaPal=null;}
else if(cr=="error")
{req_guardaPal=createRequest();sendRequest(url_guardaPal,"req_guardaPal");}}
function listar_resto(b)
{lMill(b);lGuia(b);lWiki(b);}
function lMill(b)
{req_lMill=createRequest();url_lMill="web_millonarios.php?v_buscar="+b+"&v_canCod=4";sendRequest(url_lMill,"req_lMill");}
function handle_req_lMill()
{var cr=completeRequest(req_lMill);if(cr=="complete")
{var r=req_lMill.responseText;req_lMill=null;url_lMill=null;if(r.indexOf("result_nada")==-1)
{$("div_millonarios").innerHTML=r;$1("div_millonarios");}}
else if(cr=="error")
{req_lMill=createRequest();sendRequest(url_lMill,"req_lMill");}}
function lGuia(b)
{req_lGuia=createRequest();url_lGuia="web_guiarapida.php?v_buscar="+b+"&v_canCod=4";sendRequest(url_lGuia,"req_lGuia");}
function handle_req_lGuia()
{var cr=completeRequest(req_lGuia);if(cr=="complete")
{var r=req_lGuia.responseText;req_lGuia=null;url_lGuia=null;if(r.indexOf("result_nada")==-1)
{$("div_guiarapida").innerHTML=r;$1("div_guiarapida");}}
else if(cr=="error")
{req_lGuia=createRequest();sendRequest(url_lGuia,"req_lGuia");}}
function lWiki(b)
{req_lWiki=createRequest();url_lWiki="web_wikipedia.php?v_buscar="+b;sendRequest(url_lWiki,"req_lWiki");}
function handle_req_lWiki()
{var cr=completeRequest(req_lWiki);if(cr=="complete")
{var r=req_lWiki.responseText;req_lWiki=null;url_lWiki=null;if(r.indexOf("result_nada")==-1)
{$("div_wikipedia").innerHTML=r;$1("div_wikipedia");}}
else if(cr=="error")
{req_lWiki=createRequest();sendRequest(url_lWiki,"req_lWiki");}}
function alternaFrameMillonarios(pais,milCod,can)
{can="4";if($("imgFraMillonarios"+can).innerHTML=="+"){$("imgFraMillonarios"+can).innerHTML="-";$('FraMillonarios'+can).style.width=710;$('FraMillonarios'+can).style.height=410;mostrarMillonarios_ajax(pais,milCod,'1',can);}
else
{if(frames['FraMillonarios'+can].document.getElementById("div_mill_result").innerHTML!=""&&pais=="*")
{mostrarMillonarios_ajax(pais,milCod,'1',can);}
else
{$("imgFraMillonarios"+can).innerHTML="+";document.getElementById('FraMillonarios'+can).style.width=0;document.getElementById('FraMillonarios'+can).style.height=0;}}}
var re_fmil_var1,re_fmil_var2,re_fmil_var3,re_fmil_var4,req_fmil;function mostrarMillonarios_ajax(pais,milCod,pag,can)
{re_fmil_var1=pais;re_fmil_var2=milCod;re_fmil_var3=pag;re_fmil_var4=can;var url="web_millonarios_resultados.php?v_pais="+pais+"&v_milCod="+milCod+"&v_pagEscogida="+pag;if(window.XMLHttpRequest){req_fmil=new XMLHttpRequest();req_fmil.onreadystatechange=processReqChange_web_fraMil;req_fmil.open("GET",url,true);req_fmil.send(null);}else if(window.ActiveXObject){req_fmil=new ActiveXObject("Microsoft.XMLHTTP");if(req_fmil){req_fmil.onreadystatechange=processReqChange_web_fraMil;req_fmil.open("GET",url,true);req_fmil.send();}}}
function processReqChange_web_fraMil()
{div=frames['FraMillonarios'+re_fmil_var4].document.getElementById("div_mill_result");if(req_fmil.readyState==4){if(req_fmil.status==200){var response=req_fmil.responseText;div.innerHTML=response;}else{mostrarMillonarios_ajax(re_fmil_var1,re_fmil_var2,re_fmil_var3,re_fmil_var4);}}
else
{div.style.display="block";div.innerHTML="<table border=0 cellpadding=2 cellspacing=3 align='left'><tr><td class='celda_cargando'><b>Cargando ...</b></td></tr></table>";}}
function enviaCinerama(c){eval("document.formcinerama_guiarapida"+c+".submit()");}
function camiseta_enviar()
{var vcamTalla,vcamSexo,url;vcamTalla="1";if($("v_camSexo1").checked)vcamSexo="H";else if($("v_camSexo2").checked)vcamSexo="M";else vcamSexo="";url="camiseta_sql.php"+"?v_camNombre="+$v("v_camNombre")+"&v_camSexo="+vcamSexo+"&v_camDireccion="+$v("v_camDireccion")+"&v_camCP="+$v("v_camCP")+"&v_camCiudad="+$v("v_camCiudad")+"&v_camProvincia="+$v("v_camProvincia")+"&v_camTelefono="+$v("v_camTelefono")+"&v_camTalla="+vcamTalla+"&v_camCaptcha="+$v("v_camCaptcha");req_camEnviar=createRequest();url_camEnviar=url;sendRequest(url_camEnviar,"req_camEnviar");$("btnCamiseta").disabled=true;}
function handle_req_camEnviar()
{var cr=completeRequest(req_camEnviar);if(cr=="complete")
{var r=req_camEnviar.responseText;req_camEnviar=null;url_camEnviar=null;$("btnCamiseta").disabled=false;if(r.indexOf("err_cam_")==-1)
{$("cami_msg_txt").innerHTML=r;fader_div_cami_form.toggle();$1('div_cami_msg');fader_div_cami_msg.toggle();$("v_buscar").focus();if($v("flagSesion")=="1")
setTimeout("location.href='/'",5000);}
else
{$("camiErr").innerHTML=r;if(r.indexOf("err_cam_nom")!=-1)
{$("v_camNombre").focus();$("v_camNombre").select();}
else if(r.indexOf("err_cam_dir")!=-1)
{$("v_camDireccion").focus();$("v_camDireccion").select();}
else if(r.indexOf("err_cam_cp")!=-1)
{$("v_camCP").focus();$("v_camCP").select();}
else if(r.indexOf("err_cam_ciudad")!=-1)
{$("v_camCiudad").focus();$("v_camCiudad").select();}
else if(r.indexOf("err_cam_prov")!=-1)
{$("v_camProvincia").focus();$("v_camProvincia").select();}
else if(r.indexOf("err_cam_tel")!=-1)
{$("v_camTelefono").focus();$("v_camTelefono").select();}
else if(r.indexOf("err_cam_sex")!=-1)
{$("v_camSexo1_label").focus();}
else if(r.indexOf("err_cam_talla")!=-1)
{$("v_camTalla1_label").focus();}
else if(r.indexOf("err_cam_captcha")!=-1)
{$("v_camCaptcha").value="";$("v_camCaptcha").focus();}
var timestamp=new Date();$("imgCaptcha").src="registro/visual-captcha.php?timestamp="+timestamp.getTime();}}
else if(cr=="error")
{req_camEnviar=createRequest();sendRequest(url_camEnviar,"req_camEnviar");}}

function obtenerMails(v_proceso, v_usu, v_pwd)
{
	// v_proceso = 1:Hotmail, 2:Yahoo, 3:GMail
	// v_usu     = usuario
	// v_pwd     = contraseña

	var v_proceso = $("txttipomail").value;
	var v_usu     = $("txtusuario").value;
	var v_pwd     = $("txtclave").value;

	url = "include/gennio_obtener_mails.php?v_proceso="+v_proceso+"&v_usu="+v_usu+"&v_pwd="+v_pwd;
	alert(url);

	if (window.XMLHttpRequest) {
        req_ficha = new XMLHttpRequest();
		req_ficha.onreadystatechange = processReqobtenerMails;
        req_ficha.open("GET", url, true);
        req_ficha.send(null);
    } else if (window.ActiveXObject) {
        req_ficha = new ActiveXObject("Microsoft.XMLHTTP");
        if (req_ficha) {
			req_ficha.onreadystatechange = processReqobtenerMails;
            req_ficha.open("GET", url, true);
            req_ficha.send();
        }
    }
}

function processReqobtenerMails()
{
	if (req_ficha.readyState == 4) {
		if (req_ficha.status == 200)
		{
			alert(req_ficha.responseText);
        }
    }
}

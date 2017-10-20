
function navActive(index){
    $('.layui-nav').find('li').eq(index).addClass('layui-this')
}

function portalNavActive(index){
    $('.user-result-wrap li').find('a').eq(index).addClass('active');
}

$(function(){

    $('.home-bot-wrap .live-list-wrap li').hover(function(){
        $(this).addClass('active').siblings('li').removeClass('active');
    },function(){
        $(this).removeClass('active');
    });

    $('.advance-list-wrap .pic-wrap').on('click','.btn-sure,.btn-cancel',function(){
        if($(this).hasClass('btn-sure')){
            $(this).addClass('btn-cancel').removeClass('btn-sure')
        }else {
            $(this).addClass('btn-sure').removeClass('btn-cancel')
        }
        var llid = '房间号';
        var param = {
            url:'Home/enroll',
            data:{
                llid:llid
            }
        };
        function successFun(data){
            console.log(data);

        }
        $.JsonRpc(param,successFun);
    });

    $(".good-list-wrap li").hover(function () {
        $(this).addClass('active').siblings('li').removeClass('active');
    }, function () {
        $(this).removeClass('active');

    });

    layui.use(['element','layer','form', 'laypage', 'laydate'], function(){
        var layer = layui.layer //获得layer模块
            ,laypage = layui.laypage //获得laypage模块
            ,laydate = layui.laydate //获得laydate模块
            ,form = layui.form //获得laydate模块
            ,element = layui.element;






        $("#login-btn").on('click',function(){
            layer.open({
                type: 1,
                title: false,
                resize: false,
                shadeClose:false,
                content: '<form id="login-wrap" action="">'+
                '<h1>登录</h1>'+
                '<div class="item">'+
                '<span>输入手机号</span>'+
                '<input type="text">'+
                '</div>'+
                '<div class="item">'+
                '<span>输入验证码</span>'+
                '<input type="text">'+
                '</div>'+
                '<a class="btn-getCode fr" href="javascript:void(0)">点击获取验证码</a>'+
                '<a class="btn-getCode disable" href="javascript:void(0)">60s后重新获取</a>'+
                '<div id="sub-login">登录</div>'+
                '</form>',
                success: function(layero, index){
                    iService.placehoder($('#login-wrap input'));
                }
            });
        });
        iService.placehoder($('input[type=text]'));

        $('.icon-plus').on('click',function(){

        });

        laypage.render({
            elem: 'live-page-wrap'
            ,count: 1000   //数据总数，从服务端得到
            ,pages:2
            ,limit: 36
            ,groups: 6
            ,theme :'#1dddac'
            ,layout: ['prev','page','next','skip']
            ,curr:function(){
                var page = location.search.match(/page=(\d+)/);
                return page ? page[1] : 1;
            }()
            ,jump: function(obj, first){
                if(!first){
                    location.href = '?page='+obj.curr;
                }
            }
        });

        $('.pt-wrap .avatar-wrap').hover(function(){
            $('.opacity-wrap').stop().fadeIn();
        },function(){
            $('.opacity-wrap').stop().fadeOut();
        });

        $('.pt-info-edit').on('click',function(){
            layer.open({
                type: 1,
                title: false,
                resize: false,
                shadeClose:false,
                content: '<form id="portal-info-wrap" class="form-wrap layui-form" action="">'+
                '<h1>个人设置</h1>'+
                '<div class="item-wrap">'+
                '<b>姓名：</b>'+
                '<div class="item">'+
                '<span class="placeholder">输入姓名</span>'+
                '<input type="text">'+
                '</div>'+
                '</div>'+
                '<div class="item-wrap">'+
                '<b>部门：</b>'+
                '<div class="item">'+
                '<span class="placeholder">输入部门</span>'+
                '<input type="text">'+
                '</div>'+
                '</div>'+
                '<div class="item-wrap">'+
                '<b>职务：</b>'+
                '<div class="item">'+
                '<span class="placeholder">输入职务</span>'+
                '<input type="text">'+
                '</div>'+
                '</div>'+
                '<div class="item-wrap">'+
                '<b>性别：</b>'+
                '<div class="item layui-input-block" style="border: none;">'+
                '<input type="radio" name="sex" value="男" title="男">'+
                '<input type="radio" name="sex" value="女" title="女" checked>'+
                '</div>'+
                '</div>'+
                '<div class="item-wrap" style="text-align: center;">'+
                '<div style="display: inline-block">'+
                '<button class="layui-btn layui-btn-normal" style="margin-right: 10px;">保存</button>'+
                '<span class="layui-btn layui-btn-primary" onclick="layer.closeAll()">取消</span>'+
                '</div>'+
                '</div>'+
                '</form>',
                success: function(layero, index){
                    iService.placehoder($('.form-wrap input'));
                    form.render(); //更新全部
                    form.render('select'); //刷新select选择框渲染
                }
            });
        });


        $('.user-result-wrap .avatar-wrap').on('click',function(){
            layer.open({
                type: 1,
                title: false,
                resize: false,
                shadeClose:false,
                content: '<form id="user-pic-form" class="form-wrap layui-form" action="">'+
                '<h1>修改头像</h1>'+
                '<img class="avatar" src="../../public/home/assets/img/logo.png"/><br />'+
                '<a href="javascript:void(0);" id="upload_btn_wrap">上传图片<input id="upload_btn" type="file" accept="image/jpg,image/jpeg,image/png" name=img></a>'+
                '<div class="item-wrap" style="text-align: center;">'+
                '<div style="display: inline-block">'+
                '<button class="layui-btn layui-btn-normal" style="margin-right: 10px;">保存</button>'+
                '<span class="layui-btn layui-btn-primary" onclick="layer.closeAll()">取消</span>'+
                '</div>'+
                '</div>'+
                '</form>',
                success: function(layero, index){
                    form.render(); //更新全部
                    form.render('select'); //刷新select选择框渲染
                }
            });
        });



    });
});













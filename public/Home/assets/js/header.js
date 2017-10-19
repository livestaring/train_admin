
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


    layui.use(['element','layer', 'laypage', 'laydate'], function(){
        var layer = layui.layer //获得layer模块
            ,laypage = layui.laypage //获得laypage模块
            ,laydate = layui.laydate //获得laydate模块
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
            ,limit: 30
            ,groups: 10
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



    });
});
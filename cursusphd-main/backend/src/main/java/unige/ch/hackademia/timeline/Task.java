package unige.ch.hackademia.timeline;

public class Task{

    public final String taskID;
    public final String actionType;
    public final String actionObject;
    public final String timeout;
    public final String trigger;

    public Task(String taskID,String actionType,String actionObject,String timeout,String trigger){
        this.taskID = taskID;
        this.actionType = actionType;
        this.actionObject = actionObject;
        this.timeout = timeout;
        this.trigger = trigger;
    }

    @Override
    public String toString(){
        return actionType+" "+actionObject;
    }


}

package unige.ch.hackademia.timeline;
import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;
import java.util.Set;
import javax.xml.parsers.DocumentBuilderFactory;
import org.w3c.dom.Document;
import org.w3c.dom.Element;
import java.io.File;
import org.w3c.dom.NodeList;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.stream.Collectors;
import java.util.stream.IntStream;

@SpringBootApplication
@RestController
public class TimelineApplication {

	public static void main(String[] args) {
		SpringApplication.run(TimelineApplication.class, args);
	}


	@GetMapping("/")
	public String home() {
		return "Affichage de la Timeline";
	}

	@GetMapping("/timeline")
	public String timeline() {
		try {
			var rule_model_file = "Model/GSEM_doctorate.xml";
			var xml_file = new File(rule_model_file);
			var dbfactory = DocumentBuilderFactory.newInstance();
			var db = dbfactory.newDocumentBuilder();
			Document GSEMdoctorate = db.parse(xml_file);

			GSEMdoctorate.getDocumentElement().normalize();
			NodeList taskNodes = GSEMdoctorate.getElementsByTagName("task");

			Set<Task> tasks = IntStream.range(0, taskNodes.getLength()).mapToObj((i) -> (Element) taskNodes.item(i))
					.map((task) -> new Task(task.getAttribute("taskID"),
							((Element) task.getElementsByTagName("action").item(0)).getAttribute("type"),
							((Element) task.getElementsByTagName("action").item(0)).getTextContent(),
							((Element) task.getElementsByTagName("timeout").item(0)).getTextContent(),
							((Element) task.getElementsByTagName("timeout").item(0)).getAttribute("trigger")))
					.collect(Collectors.toSet());

			Set<Task> taskWithDeadline = tasks.stream().filter((task) -> task.trigger == "")
					.collect(Collectors.toSet());

			HashMap<Integer, ArrayList<String>> taskSorted = new HashMap<>();
			IntStream.range(1, 11).forEach((i) -> {
				var list = new ArrayList<String>();
				taskSorted.put(i, list);
			});

			taskWithDeadline.stream().forEach((task) -> {
				ArrayList<String> list = taskSorted.get(Integer.parseInt(task.timeout));
				list.add(task.toString());
				taskSorted.put(Integer.parseInt(task.timeout), list);
			});

			String result = "{";
			for (var i = 1; i < 10; i++) {
				result = result + i + ":" + taskSorted.get(i) + ",";
			}
			result = result + "10:" + taskSorted.get(10) + "}";
			return result;
		} catch (Exception e) {
			e.printStackTrace();
			return "erreur pendant le traitement des données";
		}

	}

}
